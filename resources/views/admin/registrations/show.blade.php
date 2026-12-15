@extends('layouts.admin')

@section('title', 'Detail Peserta')
@section('page-title', 'Detail Peserta')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>

        <h1 class="page-heading">
            Detail Pendaftaran Peserta
        </h1>

        <p class="page-description">
            Informasi lengkap peserta workshop.
        </p>

    </div>

    <a href="{{ route('admin.registrations.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali

    </a>

</div>

<div class="row g-4">

    <!-- PARTICIPANT INFORMATION -->

    <div class="col-lg-7">

        <div class="panel-card h-100">

            <div class="stat-icon icon-purple mb-4">
                <i class="bi bi-person-vcard"></i>
            </div>

            <span class="badge text-bg-success mb-3">
                TERDAFTAR
            </span>

            <h2 class="fw-bold">

                {{ $registration->nama_lengkap }}

            </h2>

            <div class="registration-code-badge
                        d-inline-block my-3">

                {{ $registration->kode_pendaftaran }}

            </div>

            <table class="table mt-3">

                <tr>
                    <th>ID Pendaftaran</th>
                    <td>{{ $registration->id_registration }}</td>
                </tr>

                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $registration->nama_lengkap }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $registration->email }}</td>
                </tr>

                <tr>
                    <th>Nomor Telepon</th>
                    <td>{{ $registration->no_telepon }}</td>
                </tr>

                <tr>
                    <th>Instansi</th>
                    <td>{{ $registration->instansi ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Waktu Pendaftaran</th>
                    <td>
                        {{ $registration->created_at
                            ->timezone('Asia/Jakarta')
                            ->translatedFormat('d F Y, H:i') }}
                        WIB
                    </td>
                </tr>

            </table>

        </div>

    </div>

    <!-- WORKSHOP INFORMATION -->

    <div class="col-lg-5">

        <div class="panel-card h-100">

            <h5 class="panel-title mb-4">
                Workshop yang Diikuti
            </h5>

            <img src="{{ asset('storage/' .
                $registration->workshop->gambar) }}"
                 class="participant-workshop-poster"
                 alt="{{ $registration->workshop->tema }}">

            <h4 class="fw-bold mt-4">

                {{ $registration->workshop->tema }}

            </h4>

            <p class="text-secondary">

                <i class="bi bi-person me-2"></i>

                {{ $registration->workshop->pembicara }}

            </p>

            <p class="text-secondary">

                <i class="bi bi-calendar-event me-2"></i>

                {{ $registration->workshop->tanggal
                    ->translatedFormat('d F Y') }}

            </p>

            <p class="text-secondary">

                <i class="bi bi-geo-alt me-2"></i>

                {{ $registration->workshop->lokasi }}

            </p>

            <a href="{{ route('admin.workshops.show',
                $registration->workshop) }}"
               class="btn btn-primary w-100">

                Lihat Detail Workshop

                <i class="bi bi-arrow-right ms-2"></i>

            </a>

        </div>

    </div>

</div>

@endsection