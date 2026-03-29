<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
class DashboardController extends Controller
{
    public function index()
    {
        return inertia('Admin/Dashboard', [
            'stats' => [
                'users' => User::count(),
                'projects' => Project::count(),
                'tasks' => Task::count(),
            ],
            'lastProjects' => Project::latest()->limit(5)->get(),
            'lastUsers' => User::latest()->limit(5)->get(),
            'lastTasks' => Task::latest()->limit(5)->get(),
        ]);
    }
}
