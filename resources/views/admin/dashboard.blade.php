@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h1 class="page-heading">Dashboard Overview</h1>

    <p class="page-description">
        Pantau dan kelola seluruh kegiatan workshop IT.
    </p>
</div>

<!-- Welcome Banner -->

<div class="welcome-banner mb-4">

    <div class="row align-items-center">

        <div class="col-md-9">

            <span class="badge bg-light text-primary mb-3">
                ADMINISTRATION PANEL
            </span>

            <h2>
                Selamat Datang, {{ ucfirst(auth()->user()->username) }}!
            </h2>

            <p>
                Kelola informasi workshop teknologi, perbarui data,
                dan publikasikan kegiatan workshop melalui satu platform
                yang terintegrasi.
            </p>

            <a href="{{ route('admin.workshops.create') }}"
               class="btn btn-light text-primary">

                <i class="bi bi-plus-lg me-2"></i>
                Tambah Workshop

            </a>

        </div>

        <div class="col-md-3 text-center d-none d-md-block">

            <i class="bi bi-code-square"
               style="font-size: 100px; opacity: .2;">
            </i>

        </div>

    </div>

</div>

<!-- Statistics -->
<!-- Statistics -->

<div class="row g-4 mb-4">

    <div class="col-sm-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon icon-blue">
                <i class="bi bi-calendar-event"></i>
            </div>

            <div class="stat-label">
                Total Workshop
            </div>

            <div class="stat-number">
                {{ $totalWorkshops }}
            </div>

            <small class="text-secondary">
                Seluruh data workshop
            </small>

        </div>

    </div>

    <div class="col-sm-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon icon-green">
                <i class="bi bi-calendar-check"></i>
            </div>

            <div class="stat-label">
                Workshop Mendatang
            </div>

            <div class="stat-number">
                {{ $upcomingWorkshops }}
            </div>

            <small class="text-secondary">
                Jadwal mendatang
            </small>

        </div>

    </div>

    <div class="col-sm-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon icon-orange">
                <i class="bi bi-check2-circle"></i>
            </div>

            <div class="stat-label">
                Workshop Selesai
            </div>

            <div class="stat-number">
                {{ $completedWorkshops }}
            </div>

            <small class="text-secondary">
                Jadwal telah berlalu
            </small>

        </div>

    </div>

    <div class="col-sm-6 col-xl-3">

        <div class="stat-card">

            <div class="stat-icon icon-purple">
                <i class="bi bi-people"></i>
            </div>

            <div class="stat-label">
                Total Peserta
            </div>

            <div class="stat-number">
                {{ $totalParticipants }}
            </div>

            <small class="text-secondary">
                Seluruh pendaftaran
            </small>

        </div>

    </div>

</div>

<!-- Quick Actions -->

<div class="panel-card mb-4">

    <h5 class="panel-title mb-4">
        <i class="bi bi-lightning-charge me-2 text-primary"></i>
        Quick Actions
    </h5>

    <div class="row g-3">

        <div class="col-md-4">

            <a href="{{ route('admin.workshops.create') }}"
               class="btn btn-outline-primary w-100 py-3">

                <i class="bi bi-plus-circle me-2"></i>
                Tambah Workshop

            </a>

        </div>

        <div class="col-md-4">

            <a href="{{ route('admin.workshops.index') }}"
               class="btn btn-outline-primary w-100 py-3">

                <i class="bi bi-table me-2"></i>
                Kelola Data Workshop

            </a>

        </div>

        <div class="col-md-4">

            <a href="{{ route('home') }}"
               target="_blank"
               rel="noopener"
               class="btn btn-outline-primary w-100 py-3">

                <i class="bi bi-globe me-2"></i>
                Lihat Website

            </a>

        </div>

    </div>

</div>

<!-- Project Information -->
<!-- Recent Registrations -->

<div class="panel-card mb-4">

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <h5 class="panel-title mb-0">

            <i class="bi bi-clock-history text-primary me-2"></i>

            Pendaftaran Terbaru

        </h5>

        <a href="{{ route('admin.registrations.index') }}"
           class="btn btn-outline-primary btn-sm">

            Lihat Semua

        </a>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>Nama Peserta</th>
                    <th>Workshop</th>
                    <th>Kode Pendaftaran</th>
                    <th>Waktu</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                @forelse($recentRegistrations as $registration)

                    <tr>

                        <td class="fw-semibold">

                            {{ $registration->nama_lengkap }}

                        </td>

                        <td>

                            {{ $registration->workshop->tema }}

                        </td>

                        <td>

                            <span class="registration-code-badge">

                                {{ $registration->kode_pendaftaran }}

                            </span>

                        </td>

                        <td>

                            {{ $registration->created_at
                                ->timezone('Asia/Jakarta')
                                ->format('d/m/Y H:i') }}

                        </td>

                        <td>

                            <span class="badge text-bg-success">

                                Terdaftar

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="text-center text-secondary py-4">

                            Belum ada pendaftaran peserta.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Workshop Participant Statistics -->

<div class="panel-card mb-4">

    <h5 class="panel-title mb-4">

        <i class="bi bi-bar-chart text-primary me-2"></i>

        Jumlah Peserta per Workshop

    </h5>

    @forelse($workshopStatistics as $workshop)

        <div class="mb-4">

            <div class="d-flex justify-content-between mb-2">

                <span class="fw-semibold">

                    {{ $workshop->tema }}

                </span>

                <span class="text-primary fw-bold">

                    {{ $workshop->registrations_count }} peserta

                </span>

            </div>

            @php

                $percentage = $totalParticipants > 0
                    ? ($workshop->registrations_count /
                        $totalParticipants) * 100
                    : 0;

            @endphp

            <div class="progress"
                 style="height: 9px;">

                <div class="progress-bar bg-primary"
                     role="progressbar"
                     aria-label="Persentase pendaftaran workshop"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="{{ round($percentage) }}"
                     style="width: {{ $percentage }}%">

                </div>

            </div>

        </div>

    @empty

        <p class="text-secondary">
            Belum ada data workshop.
        </p>

    @endforelse

    <small class="text-secondary">
        Persentase dihitung berdasarkan distribusi seluruh pendaftaran.
    </small>

</div>

<div class="panel-card">

    <h5 class="panel-title mb-4">
        Informasi Aplikasi
    </h5>

    <div class="row g-4">

        <div class="col-md-4">
            <small class="text-secondary">Developer</small>
            <div class="fw-bold mt-1">
                Dhanil Surya Prawira
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">NIM</small>
            <div class="fw-bold mt-1">
                251011701244
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">Mata Kuliah</small>
            <div class="fw-bold mt-1">
                Rekayasa Web
            </div>
        </div>

    </div>

</div>

@endsection