<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $projects = Project::where('is_published', true)->latest()->get();
        $posts = Post::where('is_published', true)->latest()->get();

        $content = view('sitemap', compact('projects', 'posts'));

        return Response::make($content, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }
}
