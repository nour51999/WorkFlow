<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required'
        ]);

        Member::create([
            'project_id' => $project->id,
            'user_id' => $request->user_id,
            'type' => $request->type
        ]);

        return redirect()->route('admin.projects.show', $project->id);
    }

    public function destroy(Member $member)
    {
        $projectId = $member->project_id;
        $member->delete();

        return redirect()->route('admin.projects.show', $projectId);
    }
}
