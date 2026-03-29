<?php

namespace App\Http\Controllers;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        if (!$q) {
            return response()->json([
                'projects' => [],
                'tasks' => [],
                'users' => []
            ]);
        }

        return response()->json([
            'projects' => Project::where('titre', 'like', "%$q%")
                ->limit(5)
                ->get(),

            'tasks' => Task::where('titre', 'like', "%$q%")
                ->limit(5)
                ->get(),

            'users' => User::where('name', 'like', "%$q%")
                ->limit(5)
                ->get(),
        ]);
    }
}
