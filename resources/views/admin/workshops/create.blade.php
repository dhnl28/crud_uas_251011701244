@extends('layouts.admin')

@section('title', 'Tambah Workshop')
@section('page-title', 'Tambah Workshop')

@section('content')

<div class="mb-4">
    <h1 class="page-heading">Tambah Workshop</h1>

    <p class="page-description">
        Tambahkan informasi workshop IT baru.
    </p>
</div>

<div class="panel-card">

    <h5 class="panel-title mb-4">
        Informasi Workshop
    </h5>

    <form action="{{ route('admin.workshops.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.workshops.form')

        <hr class="my-4">

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-2"></i>
                Simpan Workshop
            </button>

            <a href="{{ route('admin.workshops.index') }}"
               class="btn btn-outline-secondary">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection