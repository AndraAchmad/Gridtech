@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Approved</p>
                <p class="text-3xl font-bold">{{ $doneCount }}</p>
            </div>
            <div class="text-green-500">
                <i class="fa-solid fa-check-circle fa-3x opacity-70"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">On Progress</p>
                <p class="text-3xl font-bold">{{ $onProgressCount }}</p>
            </div>
            <div class="text-blue-500">
                <i class="fa-solid fa-spinner fa-3x opacity-70"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Pending</p>
                <p class="text-3xl font-bold">{{ $pendingCount }}</p>
            </div>
            <div class="text-yellow-500">
                <i class="fa-solid fa-clock fa-3x opacity-70"></i>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">User Guide</p>
                <a href="#" class="text-blue-600 hover:underline font-semibold">Download</a>
            </div>
            <div class="text-red-500">
                <i class="fa-solid fa-file-pdf fa-3x opacity-70"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Aktivitas Proyek</h2>
        <p class="text-gray-600">Area ini bisa diisi dengan tabel detail dari semua proyek, grafik, atau linimasa (timeline).</p>
    </div>
@endsection