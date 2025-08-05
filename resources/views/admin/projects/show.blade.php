@extends('layouts.admin')

@section('content')
<div class="mt-4">
    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Unggah Gambar (Opsional)</label>
    <input type="file" name="image" id="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
</div>
<div class="space-y-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">{{ $project->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Dibuat pada: {{ $project->created_at->format('d F Y') }}</p>
            </div>
            <span class="px-3 py-1 text-sm font-bold rounded-full
                @if($project->status == 'done') bg-green-200 text-green-800
                @elseif($project->status == 'on progress') bg-blue-200 text-blue-800
                @else bg-yellow-200 text-yellow-800 @endif">
                {{ ucfirst($project->status) }}
            </span>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold mb-6">Alur Kerja Proyek</h3>
        <div class="space-y-6 border-l-2 border-gray-200 pl-6">
            @forelse ($project->workflows as $workflow)
            <div class="relative">
                <div class="absolute -left-[34px] top-1 h-4 w-4 rounded-full {{ $workflow->status == 'done' ? 'bg-green-500' : 'bg-yellow-500' }}"></div>
                <div class="flex justify-between items-center">
                    <h4 class="text-lg font-semibold">{{ $workflow->stage_name }}</h4>
                    <span class="text-xs text-gray-500">{{ $workflow->created_at->format('d M Y, H:i') }}</span>
                </div>
                <p class="mt-1 text-gray-700">{{ $workflow->description }}</p>
                @if($workflow->notes)
                <p class="mt-2 text-sm text-red-600 bg-red-50 p-2 rounded"><b>Catatan Kendala:</b> {{ $workflow->notes }}</p>
                @endif
                @if($workflow->image)
                <div class="mt-3">
                    <a href="{{ asset('storage/' . $workflow->image) }}" data-fancybox="gallery" data-caption="{{ $workflow->stage_name }}">
                        <img src="{{ asset('storage/' . $workflow->image) }}" alt="Gambar untuk {{ $workflow->stage_name }}" class="rounded-lg max-w-xs h-auto shadow-md hover:opacity-90 transition-opacity">
                    </a>
                </div>
                @endif
                <form action="{{ route('workflows.destroy', $workflow->id) }}" method="POST" class="text-right mt-2" onsubmit="return confirm('Hapus tahapan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-500 hover:underline">Hapus Tahapan</button>
                </form>
            </div>
            @empty
            <p class="text-gray-500">Belum ada alur kerja yang ditambahkan untuk proyek ini.</p>
            @endforelse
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
        <h3 class="text-xl font-semibold mb-4">Tambah Tahapan Baru</h3>
        <form action="{{ route('workflows.store', $project->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="stage_name" placeholder="Nama Tahapan (e.g., Produksi)" class="w-full px-3 py-2 border rounded" required>
                <select name="status" class="w-full px-3 py-2 border rounded">
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>
            </div>
            <textarea name="description" placeholder="Deskripsi singkat kegiatan..." class="w-full mt-4 px-3 py-2 border rounded" rows="3" required></textarea>
            <textarea name="notes" placeholder="Catatan Kendala (jika ada)..." class="w-full mt-4 px-3 py-2 border rounded" rows="2"></textarea>
            <div class="text-right mt-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Tambah</button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
  Fancybox.bind("[data-fancybox]", {
    // Your custom options
  });
</script>
@endpush