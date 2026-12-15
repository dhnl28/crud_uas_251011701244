<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWorkshops = Workshop::count();

        $upcomingWorkshops = Workshop::whereDate(
            'tanggal', '>=', today()
        )->count();

        $completedWorkshops = Workshop::whereDate(
            'tanggal', '<', today()
        )->count();

        $totalParticipants = Registration::count();

        $recentRegistrations = Registration::with('workshop')
            ->latest()
            ->take(5)
            ->get();

        $workshopStatistics = Workshop::withCount('registrations')
            ->orderByDesc('registrations_count')
            ->get();

        return view('admin.dashboard', compact(
            'totalWorkshops',
            'upcomingWorkshops',
            'completedWorkshops',
            'totalParticipants',
            'recentRegistrations',
            'workshopStatistics'
        ));
    }
}