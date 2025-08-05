@extends('layouts.admin')

@section('content')
<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
    <h2 class="text-2xl font-semibold mb-6">Edit Proyek: {{ $project->name }}</h2>
    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Nama Proyek</label>
            <input type="text" id="name" name="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $project->name }}" required>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-gray-700 font-medium mb-2">Status</label>
            <select id="status" name="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="pending" @if($project->status == 'pending') selected @endif>Pending</option>
                <option value="on progress" @if($project->status == 'on progress') selected @endif>On Progress</option>
                <option value="done" @if($project->status == 'done') selected @endif>Done</option>
            </select>
        </div>
        <div class="mb-6">
            <label for="image" class="block text-gray-700 font-medium mb-2">Ganti Gambar (Opsional)</label>
            <input type="file" id="image" name="image" class="w-full text-gray-700 border rounded-lg p-2">
            @if($project->image)
                <p class="text-sm text-gray-500 mt-2">Gambar saat ini: {{ $project->image }}</p>
            @endif
        </div>
        <div class="text-right">
            <a href="{{ route('projects.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded hover:bg-gray-400 mr-2">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Perbarui</button>
        </div>
    </form>
</div>
@endsection