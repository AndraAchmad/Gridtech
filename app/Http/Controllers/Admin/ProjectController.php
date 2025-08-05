<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Menampilkan daftar semua proyek.
     */
    // Ganti fungsi index() di dalam ProjectController
public function index(Request $request)
{
    // Ambil input dari request
    $search = $request->input('search');
    $status = $request->input('status');

    // Mulai query builder
    $query = Project::query();

    // Jika ada input pencarian, filter berdasarkan nama proyek
    if ($search) {
        $query->where('name', 'like', '%' . $search . '%');
    }

    // Jika ada input status, filter berdasarkan status
    if ($status) {
        $query->where('status', $status);
    }

    // Ambil data dengan urutan terbaru dan pagination
    $projects = $query->latest()->paginate(10)->withQueryString(); // withQueryString() agar filter tetap ada saat pindah halaman

    // Kirim data ke view
    return view('admin.projects.index', compact('projects', 'search', 'status'));
}

    /**
     * Menampilkan formulir untuk membuat proyek baru.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Menyimpan proyek baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:pending,on progress,done',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('project_images', 'public');
        }

        Project::create([
            'name' => $request->name,
            'status' => $request->status,
            'image' => $path,
        ]);

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dibuat.');
    }

    /**
     * Menampilkan formulir untuk mengedit proyek.
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Memperbarui proyek di database.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:pending,on progress,done',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $path = $project->image;
        if ($request->hasFile('image')) {
            // Optional: Hapus gambar lama jika ada
            // if ($path) { Storage::disk('public')->delete($path); }
            $path = $request->file('image')->store('project_images', 'public');
        }

        $project->update([
            'name' => $request->name,
            'status' => $request->status,
            'image' => $path,
        ]);

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil diperbarui.');
    }

    /**
     * Menghapus proyek dari database.
     */
    public function destroy(Project $project)
    {
        // Optional: Hapus gambar saat proyek dihapus
        // if ($project->image) { Storage::disk('public')->delete($project->image); }
        
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dihapus.');
    }

    // Tambahkan fungsi ini di dalam ProjectController
/**
 * Menampilkan detail satu proyek beserta alur kerjanya.
 */
public function show(Project $project)
{
    // Ambil proyek beserta relasi workflows-nya
    $project->load('workflows'); 
    return view('admin.projects.show', compact('project'));
}
}