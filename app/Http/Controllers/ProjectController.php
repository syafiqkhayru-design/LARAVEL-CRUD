<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\Project;
use App\Models\ProjectUser;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        $projectUsers = ProjectUser::all();

        return view('projects.index', compact('projects', 'projectUsers'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        // $user = User::create($validated);

        Project::create([
            'id_project'   => $request->id_project,
            'nama_project' => $request->nama_project,
            'deadline'     => $request->deadline,
        ]);

        return redirect('/projects')->with('success', 'Data project berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $project = Project::where('id_project', $id)->firstOrFail();
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_project' => 'required',
            'deadline'     => 'required|date',
        ]);

        $project = Project::where('id_project', $id)->firstOrFail();
        $project->update([
            'nama_project' => $request->nama_project,
            'deadline'     => $request->deadline,
        ]);

        return redirect('/projects')->with('success', 'Data project berhasil diperbarui!');
    }

    public function delete($id)
    {
        Project::where('id_project', $id)->delete();
        return redirect('/projects')->with('success', 'Data project berhasil dihapus!');
    }
}
