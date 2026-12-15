@extends('layouts.public')

@section('title', 'Pendaftaran Berhasil')

@section('content')

<section class="registration-section">

    <div class="container">

        <div class="success-card">

            <div class="success-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <span class="success-label">
                REGISTRATION SUCCESSFUL
            </span>

            <h1 class="fw-bold mt-3">
                Pendaftaran Berhasil!
            </h1>

            <p class="text-secondary">

                Terima kasih,
                <strong>{{ $registration->nama_lengkap }}</strong>.

                Pendaftaran workshop kamu berhasil disimpan.

            </p>

            <div class="registration-ticket mt-4">

                <small class="text-secondary">
                    KODE PENDAFTARAN
                </small>

                <h3 class="registration-code">

                    {{ $registration->kode_pendaftaran }}

                </h3>

                <p class="small text-secondary mb-0">
                    Simpan kode ini sebagai bukti pendaftaran.
                </p>

            </div>

            <div class="text-start mt-4">

                <div class="detail-info">

                    <div class="feature-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <div>
                        <small>Nama Peserta</small>
                        <h6>{{ $registration->nama_lengkap }}</h6>
                    </div>

                </div>

                <div class="detail-info">

                    <div class="feature-icon">
                        <i class="bi bi-code-square"></i>
                    </div>

                    <div>
                        <small>Workshop</small>
                        <h6>{{ $registration->workshop->tema }}</h6>
                    </div>

                </div>

                <div class="detail-info">

                    <div class="feature-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                    <div>

                        <small>Tanggal Pelaksanaan</small>

                        <h6>
                            {{ $registration->workshop->tanggal->translatedFormat('d F Y') }}
                        </h6>

                    </div>

                </div>

                <div class="detail-info">

                    <div class="feature-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>

                    <div>
                        <small>Lokasi</small>
                        <h6>{{ $registration->workshop->lokasi }}</h6>
                    </div>

                </div>

            </div>

            <div class="alert alert-light border mt-4 small">

                Pendaftaran ini merupakan bagian dari simulasi
                aplikasi TechWorkshop untuk keperluan UAS.

            </div>

            <div class="d-grid gap-3 mt-4">

                <button type="button"
                        class="btn btn-outline-primary"
                        onclick="window.print()">

                    <i class="bi bi-printer me-2"></i>

                    Cetak Bukti Pendaftaran

                </button>

                <a href="{{ route('home') }}#workshops"
                   class="btn btn-primary">

                    Explore More Workshops

                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

        </div>

    </div>

</section>

@endsection