@extends('layouts.admin')

@section('title', 'Data Workshop')
@section('page-title', 'Data Workshop')

@section('content')

<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>
        <h1 class="page-heading">Data Workshop IT</h1>

        <p class="page-description">
            Kelola seluruh informasi workshop teknologi.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">

    <a href="{{ route('admin.workshops.export-pdf') }}"
       class="btn btn-outline-danger">

        <i class="bi bi-file-earmark-pdf me-2"></i>
        Export PDF

    </a>

    <a href="{{ route('admin.workshops.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg me-2"></i>
        Tambah Workshop

    </a>

</div>

</div>

<div class="panel-card">

    <h5 class="panel-title mb-4">
        Daftar Workshop
    </h5>

    <div class="table-responsive">

        <table id="workshopTable"
               class="table table-hover align-middle w-100">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Tema</th>
                    <th>Pembicara</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Penyelenggara</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($workshops as $workshop)

                    <tr>

                        <td>{{ $workshop->id_workshop }}</td>

                        <td>
                            <img src="{{ asset('storage/' . $workshop->gambar) }}"
                                 class="workshop-thumbnail"
                                 alt="{{ $workshop->tema }}">
                        </td>

                        <td class="fw-semibold">
                            {{ $workshop->tema }}
                        </td>

                        <td>{{ $workshop->pembicara }}</td>

                        <td>{{ $workshop->lokasi }}</td>

                        <td data-order="{{ $workshop->tanggal->format('Y-m-d') }}">
                            {{ $workshop->tanggal->format('d/m/Y') }}
                        </td>

                        <td>{{ $workshop->penyelenggara }}</td>

                        <td>

                            <div class="d-flex gap-1">

                                <a href="{{ route('admin.workshops.show', $workshop) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Detail"
                                   aria-label="Detail">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a href="{{ route('admin.workshops.edit', $workshop) }}"
                                   class="btn btn-sm btn-outline-warning"
                                   title="Edit"
                                   aria-label="Edit">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('admin.workshops.destroy', $workshop) }}"
                                      method="POST"
                                      class="delete-form">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus"
                                            aria-label="Hapus">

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

        $('#workshopTable').DataTable({
            pageLength: 10,
            order: [[0, 'desc']],
            columnDefs: [
                {
                    orderable: false,
                    targets: [1, 7]
                }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data workshop',
                paginate: {
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        $(document).on('submit', '.delete-form', function (event) {

            event.preventDefault();

            const form = this;

            Swal.fire({
                title: 'Hapus Workshop?',
                text: 'Workshop beserta seluruh data pendaftarannya akan dihapus secara permanen.',                icon: 'warning',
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

    });
</script>

@endpush