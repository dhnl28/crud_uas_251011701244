@extends('layouts.admin')

@section('title', 'Edit Workshop')
@section('page-title', 'Edit Workshop')

@section('content')

<div class="mb-4">

    <h1 class="page-heading">Edit Workshop</h1>

    <p class="page-description">
        Perbarui informasi workshop IT yang tersedia.
    </p>

</div>

<div class="panel-card">

    <h5 class="panel-title mb-4">
        Edit Informasi Workshop
    </h5>

    <form action="{{ route('admin.workshops.update', $workshop) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.workshops.form')

        <hr class="my-4">

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-circle me-2"></i>
                Simpan Perubahan

            </button>

            <a href="{{ route('admin.workshops.index') }}"
               class="btn btn-outline-secondary">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection