<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Gallery;
use App\Models\TeamMember;
use App\Models\ProgressHistory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        $projectCount = $projects->count();

        // Hitung total progress dari semua project
        $totalProgress = $projectCount > 0 ? $projects->sum('progress') : 0;

        // Simpan ke history jika berubah
        $lastRecord = ProgressHistory::latest()->first();
        if (!$lastRecord || $lastRecord->total_progress != $totalProgress) {
            ProgressHistory::create(['total_progress' => $totalProgress]);
        }

        // Hitung growth
        $previousRecord = ProgressHistory::where('id', '<', $lastRecord?->id ?? PHP_INT_MAX)
            ->latest()
            ->first();

        $previousTotalProgress = $previousRecord ? $previousRecord->total_progress : 0;
        $progressGrowth = $previousTotalProgress > 0
            ? round((($totalProgress - $previousTotalProgress) / $previousTotalProgress) * 100, 2)
            : 0;

        // Ambil data lain
        $totalClients = $projectCount; // atau bisa dari model Client jika ada
        $totalGallery = Gallery::count();
        $totalTeamMembers = TeamMember::count();

        // Growth dummy (bisa disesuaikan logikanya)
        $clientGrowth = $totalClients > 0 ? round(($totalClients / max(1, $totalClients - 1) - 1) * 100, 2) : 0;
        $galleryGrowth = $totalGallery > 0 ? round(($totalGallery / max(1, $totalGallery - 1) - 1) * 100, 2) : 0;
        $teamGrowth = $totalTeamMembers > 0 ? round(($totalTeamMembers / max(1, $totalTeamMembers - 1) - 1) * 100, 2) : 0;

        // Kirim data ke view dashboard
        return view('dashboard', compact(
            'totalProgress',
            'totalClients',
            'totalGallery',
            'totalTeamMembers',
            'progressGrowth',
            'clientGrowth',
            'galleryGrowth',
            'teamGrowth'
        ));
    }
}
