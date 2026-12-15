@extends('layouts.admin')

@section('title', 'Data Peserta')
@section('page-title', 'Data Peserta')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>

        <h1 class="page-heading">
            Data Peserta Workshop
        </h1>

        <p class="page-description">
            Pantau dan kelola seluruh pendaftaran peserta workshop.
        </p>

    </div>

    <a href="{{ route('admin.registrations.export-pdf',
        request()->only('workshop')) }}"
       class="btn btn-outline-danger">

        <i class="bi bi-file-earmark-pdf me-2"></i>
        Export PDF Peserta

    </a>

</div>

<!-- STATISTIC -->

<div class="row g-4 mb-4">

    <div class="col-md-4">

        <div class="stat-card">

            <div class="stat-icon icon-purple">
                <i class="bi bi-people"></i>
            </div>

            <div class="stat-label">
                Jumlah Peserta Ditampilkan
            </div>

            <div class="stat-number">
                {{ $registrations->count() }}
            </div>

            <small class="text-secondary">
                Berdasarkan filter workshop
            </small>

        </div>

    </div>

</div>

<!-- FILTER -->

<div class="panel-card mb-4">

    <h5 class="panel-title mb-3">
        <i class="bi bi-funnel me-2 text-primary"></i>
        Filter Workshop
    </h5>

    <form method="GET"
          action="{{ route('admin.registrations.index') }}">

        <div class="row g-3 align-items-end">

            <div class="col-lg-8">

                <label for="workshop" class="form-label">
                    Pilih Workshop
                </label>

                <select name="workshop"
                        id="workshop"
                        class="form-select">

                    <option value="">
                        Semua Workshop
                    </option>

                    @foreach($workshops as $workshop)

                        <option value="{{ $workshop->id_workshop }}"

                            {{ request('workshop') == $workshop->id_workshop
                                ? 'selected' : '' }}>

                            {{ $workshop->tema }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-lg-4">

                <div class="d-flex gap-2">

                    <button class="btn btn-primary">

                        <i class="bi bi-filter me-2"></i>
                        Filter

                    </button>

                    <a href="{{ route('admin.registrations.index') }}"
                       class="btn btn-outline-secondary">

                        Reset

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<!-- TABLE -->

<div class="panel-card">

    <h5 class="panel-title mb-4">
        Daftar Pendaftaran Peserta
    </h5>

    <div class="table-responsive">

        <table id="registrationTable"
               class="table table-hover align-middle w-100">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Kode Pendaftaran</th>
                    <th>Nama Peserta</th>
                    <th>Workshop</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Instansi</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @foreach($registrations as $registration)

                    <tr>

                        <td>
                            {{ $registration->id_registration }}
                        </td>

                        <td>

                            <span class="registration-code-badge">

                                {{ $registration->kode_pendaftaran }}

                            </span>

                        </td>

                        <td class="fw-semibold">

                            {{ $registration->nama_lengkap }}

                        </td>

                        <td>

                            {{ $registration->workshop->tema }}

                        </td>

                        <td>

                            {{ $registration->email }}

                        </td>

                        <td>

                            {{ $registration->no_telepon }}

                        </td>

                        <td>

                            {{ $registration->instansi ?? '-' }}

                        </td>

                        <td>

                            <div class="d-flex gap-1">

                                <a href="{{ route('admin.registrations.show', $registration) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Detail Peserta"
                                   aria-label="Detail Peserta">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <form method="POST"
                                      action="{{ route('admin.registrations.destroy', $registration) }}"
                                      class="delete-registration">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Pendaftaran"
                                            aria-label="Hapus Pendaftaran">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function () {

        $('#registrationTable').DataTable({

            pageLength: 10,

            order: [[0, 'desc']],

            columnDefs: [
                {
                    orderable: false,
                    targets: [7]
                }
            ],

            language: {

                search: 'Cari:',

                lengthMenu: 'Tampilkan _MENU_ data',

                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',

                infoEmpty: 'Tidak ada data',

                zeroRecords: 'Data tidak ditemukan',

                emptyTable: 'Belum ada peserta terdaftar',

                paginate: {
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }

            }

        });

    });

    document.addEventListener('submit', function (event) {

        if (!event.target.matches('.delete-registration')) {
            return;
        }

        event.preventDefault();

        const form = event.target;

        Swal.fire({

            title: 'Hapus Pendaftaran?',

            text: 'Data dan bukti pendaftaran peserta ini akan dihapus secara permanen.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc2626',

            cancelButtonColor: '#64748b',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });
</script>

@endpush