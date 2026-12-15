<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Database\UniqueConstraintViolationException;

class RegistrationController extends Controller
{
    public function create(Workshop $workshop)
    {
        if ($workshop->tanggal->lt(today())) {
            return redirect()
                ->route('workshop.detail', $workshop)
                ->with('error', 'Pendaftaran workshop telah ditutup.');
        }

        return view('public.registration', compact('workshop'));
    }

    public function store(Request $request, Workshop $workshop)
    {
        if ($workshop->tanggal->lt(today())) {
            return redirect()
                ->route('workshop.detail', $workshop)
                ->with('error', 'Pendaftaran workshop telah ditutup.');
        }

        $request->merge([
            'email' => Str::lower(trim($request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|min:3|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('registrations', 'email')
                    ->where('id_workshop', $workshop->id_workshop),
            ],

            'no_telepon' => [
                'required',
                'regex:/^\+?[0-9]{10,15}$/',
            ],

            'instansi' => 'nullable|string|max:255',

        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar pada workshop tersebut.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'no_telepon.regex' => 'Nomor telepon harus terdiri dari 10-15 digit angka.',
            'instansi.max' => 'Nama instansi maksimal 255 karakter.',
        ]);

        $validated['id_workshop'] = $workshop->id_workshop;

        $validated['kode_pendaftaran'] =
            'TW-' . now()->format('Ymd') . '-' .
            Str::upper(Str::random(12));

        try {
            $registration = Registration::create($validated);
        } catch (UniqueConstraintViolationException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'email' => 'Pendaftaran duplikat terdeteksi. Silakan periksa data atau coba kembali.',
                ]);
        }

        return redirect()
            ->route('registration.success')
            ->with('registration_id', $registration->id_registration);
    }

    public function success(Request $request)
    {
        $registrationId = $request->session()->get('registration_id');

        if (!$registrationId) {
            return redirect()->route('home');
        }

        $registration = Registration::with('workshop')
            ->findOrFail($registrationId);

        return view('public.registration-success', compact('registration'));
    }
}