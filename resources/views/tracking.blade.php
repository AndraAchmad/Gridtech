@extends('layouts.app') @section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Lacak Kemajuan Proyek</h1>
<form action="{{ route('tracking') }}" method="GET" class="mb-8 bg-white p-4 rounded-lg shadow">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="text" name="search" placeholder="Cari proyek..." class="w-full px-4 py-2 border rounded-lg" value="{{ $search ?? '' }}">
        <select name="status" class="w-full px-4 py-2 border rounded-lg">
            <option value="">Semua Status</option>
            <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="on progress" {{ ($status ?? '') == 'on progress' ? 'selected' : '' }}>On Progress</option>
            <option value="done" {{ ($status ?? '') == 'done' ? 'selected' : '' }}>Done</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Filter</button>
    </div>
</form>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse ($projects as $project)
            <a href="{{ route('tracking.show', $project->id) }}" class="block bg-white rounded-lg shadow-md overflow-hidden transform hover:-translate-y-1 transition-transform duration-300">
                @if ($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">Tidak ada gambar</span>
                    </div>
                @endif
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $project->name }}</h2>
                    <div class="flex items-center text-sm text-gray-600 mb-4">
                        <i class="fa-solid fa-calendar-alt mr-2"></i>
                        <span>Dibuat pada: {{ $project->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500">Status:</span>
                        <span class="px-3 py-1 text-xs font-bold rounded-full
                            @if($project->status == 'done') bg-green-100 text-green-800
                            @elseif($project->status == 'on progress') bg-blue-100 text-blue-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Saat ini belum ada proyek yang bisa dilacak.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $projects->links() }}
    </div>
</div>
@endsection