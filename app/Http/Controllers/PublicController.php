<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Post;

class PublicController extends Controller
{
    public function home()
    {
        $services = Service::where('is_published', true)->take(3)->get();
        $projects = Project::where('is_published', true)->take(4)->get();
        $testimonials = Testimonial::where('is_published', true)->latest()->get();
        $recent_posts = Post::where('is_published', true)->latest()->take(3)->get();

        // Dynamic Stats
        // We use a base fallback to ensure the site doesn't look empty initially if DB is fresh
        $projectCount = Project::where('is_published', true)->count();
        $clientCount = Project::where('is_published', true)->distinct('client')->count();
        $startYear = 2020;

        $stats = [
            'projects_count' => ($projectCount > 5 ? $projectCount : '5') . '+',
            'clients_count' => ($clientCount > 3 ? $clientCount : '3') . '+',
            'years_count' => (now()->year - $startYear) . '+'
        ];

        return view('pages.home', compact('services', 'projects', 'testimonials', 'recent_posts', 'stats'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        $services = Service::where('is_published', true)->get();
        return view('pages.services', compact('services'));
    }

    public function portfolio()
    {
        $projects = Project::where('is_published', true)->get();
        return view('pages.portfolio', compact('projects'));
    }

    public function projectShow($slug)
    {
        $project = Project::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('pages.project-detail', compact('project'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function blog()
    {
        $posts = Post::where('is_published', true)->latest()->paginate(9);
        return view('pages.insights', compact('posts'));
    }

    public function blogShow($slug)
    {
        $post = Post::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $related_posts = Post::where('is_published', true)->where('id', '!=', $post->id)->latest()->take(3)->get();
        return view('pages.insight-detail', compact('post', 'related_posts'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return view('pages.search', [
                'query' => $query,
                'services' => collect(),
                'projects' => collect(),
                'posts' => collect()
            ]);
        }

        $services = Service::where('is_published', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })->get();

        $projects = Project::where('is_published', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('client', 'like', "%{$query}%");
            })->get();

        $posts = Post::where('is_published', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('excerpt', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%");
            })->get();

        return view('pages.search', compact('query', 'services', 'projects', 'posts'));
    }
}
