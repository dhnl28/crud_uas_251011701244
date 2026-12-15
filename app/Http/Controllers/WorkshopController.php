<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class WorkshopController extends Controller
{
    public function index()
    {
        $workshops = Workshop::latest()->get();

        return view('admin.workshops.index', compact('workshops'));
    }

    public function create()
    {
    return view('admin.workshops.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tema' => 'required|string|max:255',
            'pembicara' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'penyelenggara' => 'required|string|max:255',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('workshops', 'public');

        Workshop::create($validated);

        return redirect()
            ->route('admin.workshops.index')
            ->with('success', 'Data workshop berhasil ditambahkan.');
    }

    public function show(Workshop $workshop)
    {
        return view('admin.workshops.show', compact('workshop'));
    }

    public function edit(Workshop $workshop)
    {
        return view('admin.workshops.edit', compact('workshop'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tema' => 'required|string|max:255',
            'pembicara' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'penyelenggara' => 'required|string|max:255',
        ]);

        $oldImage = $workshop->gambar;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('workshops', 'public');
        } else {
            unset($validated['gambar']);
        }

        $workshop->update($validated);

        if ($request->hasFile('gambar') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.workshops.index')
            ->with('success', 'Data workshop berhasil diperbarui.');
    }

    public function destroy(Workshop $workshop)
    {
        $gambar = $workshop->gambar;

        $workshop->delete();

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()
            ->route('admin.workshops.index')
            ->with('success', 'Data workshop berhasil dihapus.');
    }

    public function exportPdf()
{
    $workshops = Workshop::orderBy('id_workshop', 'asc')->get();

    $printedAt = now()->timezone('Asia/Jakarta');

    $today = $printedAt->toDateString();

    $totalWorkshops = $workshops->count();

    $upcomingWorkshops = $workshops->filter(function ($workshop) use ($today) {
        return $workshop->tanggal->toDateString() >= $today;
    })->count();

    $completedWorkshops = $totalWorkshops - $upcomingWorkshops;

    $pdf = Pdf::loadView('admin.workshops.pdf', compact(
        'workshops',
        'totalWorkshops',
        'upcomingWorkshops',
        'completedWorkshops',
        'printedAt',
        'today'
    ))->setPaper('a4', 'landscape')
      ->setOption('isPhpEnabled', false);

    $pdf->addInfo([
        'Title' => 'Laporan Data Workshop IT',
        'Author' => 'Dhanil Surya Prawira',
        'Subject' => 'Laporan TechWorkshop',
    ]);

    // Render dokumen sebelum menambahkan nomor halaman
    $pdf->render();

    $dompdf = $pdf->getDomPDF();

    $canvas = $dompdf->getCanvas();

    $font = $dompdf->getFontMetrics()
        ->getFont('DejaVu Sans', 'normal');

    $canvas->page_text(
        $canvas->get_width() - 120,
        $canvas->get_height() - 22,
        'Halaman {PAGE_NUM} dari {PAGE_COUNT}',
        $font,
        8,
        [0.4, 0.45, 0.55]
    );

    return $pdf->download(
        'Laporan-Workshop-IT-' .
        $printedAt->format('Y-m-d') . '.pdf'
    );
}
}