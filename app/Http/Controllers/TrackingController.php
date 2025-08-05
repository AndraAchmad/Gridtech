<?php

namespace App\Http\Controllers;

use App\Models\Project; // Gunakan model Project
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Menampilkan halaman pelacakan proyek untuk user.
     */
    // Ganti fungsi index() di dalam TrackingController
public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');

    $query = Project::query();

    if ($search) {
        $query->where('name', 'like', '%' . $search . '%');
    }

    if ($status) {
        $query->where('status', $status);
    }
    
    $projects = $query->latest()->paginate(8)->withQueryString();

    return view('tracking', compact('projects', 'search', 'status'));
}

public function show(Project $project)
{
    // Ambil data proyek beserta relasi workflows-nya
    $project->load('workflows');

    return view('tracking-show', compact('project'));
}
}