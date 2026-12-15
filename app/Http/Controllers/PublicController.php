<?php

namespace App\Http\Controllers;

use App\Models\Workshop;

class PublicController extends Controller
{
    public function index()
    {
        $workshops = Workshop::orderBy('tanggal', 'desc')->get();

        $totalWorkshops = Workshop::count();

        $upcomingWorkshops = Workshop::whereDate(
            'tanggal', '>=', today()
        )->count();

        $completedWorkshops = Workshop::whereDate(
            'tanggal', '<', today()
        )->count();

        return view('public.home', compact(
            'workshops',
            'totalWorkshops',
            'upcomingWorkshops',
            'completedWorkshops'
        ));
    }

    public function show(Workshop $workshop)
    {
        return view('public.detail', compact('workshop'));
    }
}