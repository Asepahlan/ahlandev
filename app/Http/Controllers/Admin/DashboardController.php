<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        $servicesCount = Service::count();
        $projectsCount = Project::count();
        $postsCount = \App\Models\Post::count();
        $messagesCount = \App\Models\Message::count();

        return view('admin.dashboard', compact('servicesCount', 'projectsCount', 'postsCount', 'messagesCount'));
    }
}
