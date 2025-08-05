@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('tracking') }}" class="inline-flex items-center text-blue-600 hover:underline mb-6">
        <i class="fa-solid fa-arrow-left mr-2"></i>
        Kembali ke Semua Proyek
    </a>

    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $project->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">Dibuat pada: {{ $project->created_at->format('d F Y') }}</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <span class="px-3 py-1 text-sm font-bold rounded-full
                    @if($project->status == 'done') bg-green-100 text-green-800
                    @elseif($project->status == 'on progress') bg-blue-100 text-blue-800
                    @else bg-yellow-100 text-yellow-800 @endif">
                    Status: {{ ucfirst($project->status) }}
                </span>
            </div>
        </div>
    </div>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-xl font-semibold mb-4">Pusat Dokumen</h3>

    <form action="{{ route('documents.store', $project->id) }}" method="POST" enctype="multipart/form-data" class="mb-6 border-b pb-6">
        @csrf
        <label for="files" class="block text-sm font-medium text-gray-700 mb-2">Unggah Dokumen Baru (Bisa lebih dari satu)</label>
        <input type="file" name="files[]" id="files" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        <button type="submit" class="mt-4 bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900 text-sm">Unggah</button>
    </form>

    <div class="space-y-3">
        @forelse($project->documents as $doc)
            <div class="flex justify-between items-center p-2 rounded hover:bg-gray-50">
                <div class="flex items-center">
                    <i class="fa-solid fa-file-alt text-gray-500 mr-3"></i>
                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-blue-600 hover:underline">{{ $doc->file_name }}</a>
                    <span class="text-xs text-gray-500 ml-2">({{ round($doc->file_size / 1024, 2) }} KB)</span>
                </div>
                <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        @empty
            <p class="text-gray-500">Belum ada dokumen yang diunggah.</p>
        @endforelse
    </div>
</div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-6 text-gray-700">Linimasa Pengerjaan</h3>
        @if($project->workflows->isEmpty())
            <p class="text-gray-500">Belum ada pembaruan alur kerja untuk proyek ini.</p>
        @else
            <div class="relative border-l-2 border-gray-200 pl-6 space-y-8">
                @foreach ($project->workflows as $workflow)
                <div class="relative">
                    <div class="absolute -left-[35px] top-1 h-4 w-4 rounded-full flex items-center justify-center {{ $workflow->status == 'done' ? 'bg-green-500' : 'bg-yellow-500' }}">
                        @if($workflow->status == 'done')
                        <i class="fa-solid fa-check fa-xs text-white"></i>
                        @endif
                    </div>
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-semibold text-gray-800">{{ $workflow->stage_name }}</h4>
                        <span class="text-xs text-gray-500">{{ $workflow->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <p class="mt-1 text-gray-600">{{ $workflow->description }}</p>
                    @if($workflow->notes)
                    <p class="mt-2 text-sm text-red-700 bg-red-50 p-3 rounded-md border border-red-200">
                        <b class="font-semibold">Catatan:</b> {{ $workflow->notes }}
                    </p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
    <div class="mt-8 bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-xl font-semibold mb-4 text-gray-700">Dokumen Proyek</h3>
    <div class="space-y-3">
        @forelse($project->documents as $doc)
            <div class="flex justify-between items-center p-2 rounded hover:bg-gray-50">
                <div class="flex items-center">
                    <i class="fa-solid fa-file-alt text-gray-500 mr-3 fa-lg"></i>
                    <div>
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-blue-600 hover:underline font-medium">{{ $doc->file_name }}</a>
                        <p class="text-xs text-gray-500">{{ round($doc->file_size / 1024, 2) }} KB</p>
                    </div>
                </div>
                <a href="{{ asset('storage/' . $doc->file_path) }}" download class="text-gray-500 hover:text-blue-600">
                    <i class="fa-solid fa-download"></i>
                </a>
            </div>
        @empty
            <p class="text-gray-500">Tidak ada dokumen yang dilampirkan untuk proyek ini.</p>
        @endforelse
    </div>
</div>
</div>
@endsection