<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate(['files.*' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,png,jpeg|max:10240']); // max 10MB per file

        foreach ($request->file('files') as $file) {
            $path = $file->store('project_documents', 'public');

            $project->documents()->create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
            ]);
        }
        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    public function destroy(Document $document)
    {
        // Hapus file dari storage
        Storage::disk('public')->delete($document->file_path);
        // Hapus record dari database
        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}