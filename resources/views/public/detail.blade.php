@extends('layouts.public')

@section('title', $workshop->tema)

@section('content')

<section class="detail-section">

    <div class="container">

        <a href="{{ route('home') }}#workshops"
           class="btn btn-outline-secondary mb-4">

            <i class="bi bi-arrow-left me-2"></i>

            Kembali ke Workshop

        </a>

        <div class="detail-card">

            <div class="row g-5">

                <div class="col-lg-5">

                    <img src="{{ asset('storage/' . $workshop->gambar) }}"
                         class="detail-poster"
                         alt="{{ $workshop->tema }}">

                </div>

                <div class="col-lg-7">

                    <span class="section-label">
                        TECHNOLOGY WORKSHOP
                    </span>

                    <h1 class="detail-title">

                        {{ $workshop->tema }}

                    </h1>

                    @if($workshop->tanggal->isToday())

                        <span class="badge text-bg-primary mb-3">
                            Hari Ini
                        </span>

                    @elseif($workshop->tanggal->gt(today()))

                        <span class="badge text-bg-success mb-3">
                            Workshop Mendatang
                        </span>

                    @else

                        <span class="badge text-bg-secondary mb-3">
                            Workshop Selesai
                        </span>

                    @endif

                    <div class="detail-info">

                        <div class="feature-icon">

                            <i class="bi bi-person"></i>

                        </div>

                        <div>

                            <small>Pembicara</small>

                            <h6>{{ $workshop->pembicara }}</h6>

                        </div>

                    </div>

                    <div class="detail-info">

                        <div class="feature-icon">

                            <i class="bi bi-calendar-event"></i>

                        </div>

                        <div>

                            <small>Tanggal Pelaksanaan</small>

                            <h6>

                                {{ $workshop->tanggal->translatedFormat('d F Y') }}

                            </h6>

                        </div>

                    </div>

                    <div class="detail-info">

                        <div class="feature-icon">

                            <i class="bi bi-geo-alt"></i>

                        </div>

                        <div>

                            <small>Lokasi Workshop</small>

                            <h6>{{ $workshop->lokasi }}</h6>

                        </div>

                    </div>

                    <div class="detail-info">

                        <div class="feature-icon">

                            <i class="bi bi-building"></i>

                        </div>

                        <div>

                            <small>Penyelenggara</small>

                            <h6>{{ $workshop->penyelenggara }}</h6>

                        </div>

                    </div>

                    @if(session('error'))

    <div class="alert alert-danger mt-4">
        {{ session('error') }}
    </div>

@endif

<div class="registration-box mt-4">

    @if($workshop->tanggal->gte(today()))

        <span class="registration-label">
            <i class="bi bi-check-circle-fill me-1"></i>
            PENDAFTARAN DIBUKA
        </span>

        <h4 class="fw-bold mt-3">
            Siap meningkatkan skill kamu?
        </h4>

        <p class="text-secondary">
            Ikuti workshop ini dan mulai eksplorasi
            pengetahuan teknologi bersama TechWorkshop.
        </p>

        <a href="{{ route('registration.create', $workshop) }}"
           class="btn btn-primary w-100 py-3">

            Daftar Workshop Sekarang

            <i class="bi bi-arrow-right ms-2"></i>

        </a>

        <div class="registration-note">

            <i class="bi bi-info-circle me-1"></i>

            Tidak perlu membuat akun untuk mendaftar.

        </div>

    @else

        <span class="badge text-bg-secondary mb-3">
            PENDAFTARAN DITUTUP
        </span>

        <h4 class="fw-bold">
            Workshop Telah Selesai
        </h4>

        <p class="text-secondary">
            Jadwal workshop ini telah berlalu.
            Temukan workshop lainnya yang masih tersedia.
        </p>

        <button class="btn btn-secondary w-100 py-3"
                disabled>

            <i class="bi bi-lock me-2"></i>

                Pendaftaran Ditutup

                                        </button>

                                @endif

                        </div>
                </div>

            </div>

        </div>

    </div>

</section>

@endsection