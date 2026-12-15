@extends('layouts.admin')

@section('title', 'Detail Workshop')
@section('page-title', 'Detail Workshop')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>

        <h1 class="page-heading">Detail Workshop</h1>

        <p class="page-description">
            Informasi lengkap workshop IT.
        </p>

    </div>

    <a href="{{ route('admin.workshops.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali

    </a>

</div>

<div class="panel-card">

    <div class="row g-4">

        <div class="col-lg-5">

            <img src="{{ asset('storage/' . $workshop->gambar) }}"
                 class="img-fluid rounded-4 w-100"
                 alt="{{ $workshop->tema }}">

        </div>

        <div class="col-lg-7">

            <span class="badge text-bg-primary mb-3">
                IT WORKSHOP
            </span>

            <h2 class="fw-bold mb-4">
                {{ $workshop->tema }}
            </h2>

            <table class="table">

                <tr>
                    <th>ID Workshop</th>
                    <td>{{ $workshop->id_workshop }}</td>
                </tr>

                <tr>
                    <th>Pembicara</th>
                    <td>{{ $workshop->pembicara }}</td>
                </tr>

                <tr>
                    <th>Lokasi</th>
                    <td>{{ $workshop->lokasi }}</td>
                </tr>

                <tr>
                    <th>Tanggal</th>
                    <td>
                        {{ $workshop->tanggal->translatedFormat('d F Y') }}
                    </td>
                </tr>

                <tr>
                    <th>Penyelenggara</th>
                    <td>{{ $workshop->penyelenggara }}</td>
                </tr>

                <tr>
                    <th>Status</th>

                    <td>

                        @if($workshop->tanggal->isToday())

                            <span class="badge text-bg-primary">
                                Hari Ini
                            </span>

                        @elseif($workshop->tanggal->isFuture())

                            <span class="badge text-bg-success">
                                Mendatang
                            </span>

                        @else

                            <span class="badge text-bg-secondary">
                                Selesai
                            </span>

                        @endif

                    </td>
                </tr>

            </table>

            <a href="{{ route('admin.workshops.edit', $workshop) }}"
               class="btn btn-primary">

                <i class="bi bi-pencil-square me-2"></i>
                Edit Workshop

            </a>

        </div>

    </div>

</div>

@endsection