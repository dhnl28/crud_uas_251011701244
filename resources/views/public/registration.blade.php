@extends('layouts.public')

@section('title', 'Pendaftaran Workshop')

@section('content')

<section class="registration-section">

    <div class="container">

        <a href="{{ route('workshop.detail', $workshop) }}"
           class="btn btn-outline-secondary mb-4">

            <i class="bi bi-arrow-left me-2"></i>

            Kembali ke Detail

        </a>

        <div class="mb-5">

            <span class="section-label">
                WORKSHOP REGISTRATION
            </span>

            <h1 class="detail-title mb-2">
                Mulai Perjalanan Belajarmu.
            </h1>

            <p class="text-secondary">
                Lengkapi informasi berikut untuk mengikuti workshop.
            </p>

        </div>

        <div class="row g-4">

            <!-- FORM PENDAFTARAN -->

            <div class="col-lg-7">

                <div class="registration-card">

                    <div class="feature-icon mb-4">
                        <i class="bi bi-person-plus"></i>
                    </div>

                    <h4 class="fw-bold">
                        Informasi Peserta
                    </h4>

                    <p class="text-secondary mb-4">
                        Pastikan informasi yang dimasukkan sudah benar.
                    </p>

                    @if($errors->any())

                        <div class="alert alert-danger">

                            <strong>
                                Periksa kembali data pendaftaran.
                            </strong>

                            <ul class="mb-0 mt-2">

                                @foreach($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('registration.store', $workshop) }}"
                          method="POST">

                        @csrf

                        <div class="mb-4">

                            <label for="nama_lengkap"
                                   class="form-label fw-semibold">

                                Nama Lengkap
                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   id="nama_lengkap"
                                   name="nama_lengkap"
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   placeholder="Masukkan nama lengkap"
                                   value="{{ old('nama_lengkap') }}"
                                   maxlength="255"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label for="email"
                                   class="form-label fw-semibold">

                                Email
                                <span class="text-danger">*</span>

                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="nama@email.com"
                                   value="{{ old('email') }}"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label for="no_telepon"
                                   class="form-label fw-semibold">

                                Nomor Telepon
                                <span class="text-danger">*</span>

                            </label>

                            <input type="tel"
                                   id="no_telepon"
                                   name="no_telepon"
                                   class="form-control @error('no_telepon') is-invalid @enderror"
                                   placeholder="Contoh: 081234567890"
                                   value="{{ old('no_telepon') }}"
                                   maxlength="16"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label for="instansi"
                                   class="form-label fw-semibold">

                                Asal Instansi

                                <small class="text-secondary">
                                    (Opsional)
                                </small>

                            </label>

                            <input type="text"
                                   id="instansi"
                                   name="instansi"
                                   class="form-control"
                                   placeholder="Universitas atau perusahaan"
                                   value="{{ old('instansi') }}"
                                   maxlength="255">

                        </div>

                        <div class="alert alert-light border small">

                            <i class="bi bi-info-circle text-primary me-1"></i>

                            TechWorkshop merupakan aplikasi simulasi
                            Ujian Akhir Semester. Gunakan data contoh
                            untuk melakukan pendaftaran.

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 py-3">

                            Konfirmasi Pendaftaran

                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>

                    </form>

                </div>

            </div>

            <!-- WORKSHOP SUMMARY -->

            <div class="col-lg-5">

                <div class="registration-card">

                    <span class="section-label">
                        WORKSHOP SUMMARY
                    </span>

                    <img src="{{ asset('storage/' . $workshop->gambar) }}"
                         class="registration-poster"
                         alt="{{ $workshop->tema }}">

                    <h4 class="fw-bold mt-4 mb-3">
                        {{ $workshop->tema }}
                    </h4>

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

                            <small>Tanggal</small>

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
                            <small>Lokasi</small>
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

                </div>

            </div>

        </div>

    </div>

</section>

@endsection