<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>Laporan Peserta Workshop</title>

    <style>

        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #0f172a;
        }

        .header {
            background: #0f172a;
            color: white;
            padding: 18px;
            border-bottom: 4px solid #2563eb;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
        }

        .brand span {
            color: #22d3ee;
        }

        .tagline {
            font-size: 9px;
            color: #cbd5e1;
        }

        h1 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .information {
            color: #475569;
            line-height: 1.8;
        }

        .statistic {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 12px;
            margin: 15px 0;
        }

        .statistic strong {
            color: #2563eb;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            display: table-header-group;
        }

        th {
            background: #1e3a8a;
            color: white;
            padding: 9px 5px;
            text-align: left;
            font-size: 8px;
        }

        td {
            padding: 9px 5px;
            border: 1px solid #e2e8f0;
            font-size: 8px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        tr {
            page-break-inside: avoid;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .footer {
            margin-top: 20px;
            color: #64748b;
            font-size: 8px;
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
        }

    </style>

</head>

<body>

    <div class="header">

        <div class="brand">
            Tech<span>Workshop.</span>
        </div>

        <div class="tagline">
            Explore Technology. Upgrade Your Skills.
        </div>

    </div>

    <h1>
        Laporan Data Peserta Workshop
    </h1>

    <div class="information">

        <strong>Nama Mahasiswa:</strong>
        Dhanil Surya Prawira

        <br>

        <strong>NIM:</strong>
        251011701244

        <br>

        <strong>Workshop:</strong>

        {{ $selectedWorkshop
            ? $selectedWorkshop->tema
            : 'Seluruh Workshop' }}

        <br>

        <strong>Tanggal Cetak:</strong>

        {{ $printedAt->translatedFormat('d F Y, H:i') }}
        WIB

    </div>

    <div class="statistic">

        TOTAL PENDAFTARAN:

        <strong>{{ $totalParticipants }}</strong>

    </div>

    <table>

        <thead>

            <tr>

                <th style="width: 4%">ID</th>

                <th style="width: 17%">Kode Pendaftaran</th>

                <th style="width: 14%">Nama Peserta</th>

                <th style="width: 19%">Workshop</th>

                <th style="width: 17%">Email</th>

                <th style="width: 10%">Telepon</th>

                <th style="width: 11%">Instansi</th>

                <th style="width: 8%">Tanggal Daftar</th>

            </tr>

        </thead>

        <tbody>

            @forelse($registrations as $registration)

                <tr>

                    <td>
                        {{ $registration->id_registration }}
                    </td>

                    <td>
                        {{ $registration->kode_pendaftaran }}
                    </td>

                    <td>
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
                        {{ $registration->created_at
                            ->timezone('Asia/Jakarta')
                            ->format('d/m/Y') }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" style="text-align: center;">

                        Belum ada peserta terdaftar.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">

        Laporan internal administrator TechWorkshop.
        Data peserta tidak untuk disebarluaskan.

        <br>

        Aplikasi simulasi Ujian Akhir Semester Rekayasa Web
        — Universitas Pamulang.

    </div>

</body>

</html>