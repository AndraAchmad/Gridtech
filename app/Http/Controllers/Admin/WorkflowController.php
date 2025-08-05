<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Workflow;
use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    // Ganti metode store() di dalam WorkflowController
public function store(Request $request, Project $project)
{
    $request->validate([
        'stage_name' => 'required|string|max:255',
        'description' => 'required|string',
        'notes' => 'nullable|string',
        'status' => 'required|in:pending,done',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096', // Tambahkan validasi gambar
    ]);

    // Siapkan data, termasuk path gambar jika ada
    $data = $request->all();
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('workflow_images', 'public');
        $data['image'] = $path;
    }

    // Buat workflow baru dengan data yang sudah disiapkan
    $project->workflows()->create($data);

    return back()->with('success', 'Tahapan kerja berhasil ditambahkan.');
}

    public function destroy(Workflow $workflow)
    {
        $workflow->delete();
        return back()->with('success', 'Tahapan kerja berhasil dihapus.');
    }
}