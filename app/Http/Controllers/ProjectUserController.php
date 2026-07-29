<?php

namespace App\Http\Controllers;

use App\Models\ProjectUser;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectUserController extends Controller
{
    // 1. READ: Menampilkan daftar anggota project
    public function index()
    {
        $projectUsers = ProjectUser::all();
        return view('project_users.index', compact('projectUsers'));
    }

    // 2. CREATE (Form): Ambil data User & Project untuk pilihan Dropdown
    public function create()
    {
        $users = User::all();
        $projects = Project::all();
        return view('project_users.create', compact('users', 'projects'));
    }

    // 2. CREATE (Store): Simpan data hubungan ke database
    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required',
            'id_project' => 'required',
            'role'       => 'required',
        ]);

        ProjectUser::create([
            'user_id'    => $request->user_id,
            'id_project' => $request->id_project,
            'role'       => $request->role,
        ]);

        return redirect('/project-users')->with('success', 'Anggota tim berhasil ditambahkan!');
    }

    // 3. DELETE: Menghapus anggota dari project
    public function destroy($id)
    {
        ProjectUser::destroy($id);
        return redirect('/project-users')->with('success', 'Anggota tim berhasil dihapus!');
    }
}
