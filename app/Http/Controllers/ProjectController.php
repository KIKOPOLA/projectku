<?php

namespace App\Http\Controllers;

use App\Models\Project;  // Jangan lupa ini, supaya bisa pakai model Project

class ProjectController extends Controller
{
    public function index()
    {
        // Ambil semua data projects dari tabel projects di database
        $projects = Project::all();

        // Kirim data $projects ke view 'projects.index'
        return view('projects.index', compact('projects'));
    }
}
