<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::with('workshop');

        if ($request->filled('workshop')) {
            $query->where('id_workshop', $request->workshop);
        }

        $registrations = $query->latest()->get();

        $workshops = Workshop::orderBy('tema')->get();

        return view('admin.registrations.index', compact(
            'registrations',
            'workshops'
        ));
    }

    public function show(Registration $registration)
    {
        $registration->load('workshop');

        return view('admin.registrations.show', compact(
            'registration'
        ));
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $query = Registration::with('workshop');

        $selectedWorkshop = null;

        if ($request->filled('workshop')) {

            $selectedWorkshop = Workshop::findOrFail(
                $request->workshop
            );

            $query->where(
                'id_workshop',
                $selectedWorkshop->id_workshop
            );
        }

        $registrations = $query->latest()->get();

        $totalParticipants = $registrations->count();

        $printedAt = now()->timezone('Asia/Jakarta');

        $pdf = Pdf::loadView(
            'admin.registrations.pdf',
            compact(
                'registrations',
                'totalParticipants',
                'printedAt',
                'selectedWorkshop'
            )
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan-Peserta-Workshop-' .
            $printedAt->format('Y-m-d') . '.pdf'
        );
    }
}