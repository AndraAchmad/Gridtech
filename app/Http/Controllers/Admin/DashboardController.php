<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project; // Gunakan model Project yang baru
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua proyek untuk sidebar, urutkan dari yang terbaru
        $projects = Project::latest()->get();

        // Hitung jumlah untuk kartu status
        $approvedCount = Project::where('status', 'done')->count();
        $waitingCount = Project::where('status', 'on progress')->count();
        $pendingCount = Project::where('status', 'pending')->count();

        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'projects', 
            'approvedCount', 
            'waitingCount', 
            'pendingCount'
        ));
    }
}