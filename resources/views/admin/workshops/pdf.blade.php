<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>Laporan Data Workshop IT</title>

    <style>

    @page {
        margin: 25px 30px 40px;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 9px;
        color: #0f172a;
        margin: 0;
    }

    .report-header {
        background-color: #0f172a;
        color: #ffffff;
        padding: 12px 18px;
        border-bottom: 4px solid #2563eb;
    }

    .brand {
        font-size: 22px;
        font-weight: bold;
        margin: 0;
    }

    .brand span {
        color: #22d3ee;
    }

    .brand-tagline {
        color: #cbd5e1;
        font-size: 8px;
        margin-top: 3px;
    }

    .report-title {
        font-size: 18px;
        font-weight: bold;
        margin: 12px 0 3px;
    }

    .report-subtitle {
        color: #64748b;
        font-size: 9px;
        margin-bottom: 8px;
    }

    .information-table {
        width: 100%;
        margin-bottom: 8px;
        border-collapse: collapse;
    }

    .information-table td {
        width: 50%;
        padding: 2px 0;
        vertical-align: top;
    }

    .info-label {
        color: #64748b;
        font-size: 8px;
    }

    .info-value {
        font-size: 9px;
        font-weight: bold;
    }

    .statistics-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 5px;
        margin-bottom: 8px;
    }

    .statistics-table td {
        width: 33.33%;
        padding: 7px 10px;
        border: 1px solid #e2e8f0;
        vertical-align: top;
    }

    .stat-blue {
        background-color: #eff6ff;
        border-top: 3px solid #2563eb !important;
    }

    .stat-green {
        background-color: #f0fdf4;
        border-top: 3px solid #16a34a !important;
    }

    .stat-orange {
        background-color: #fff7ed;
        border-top: 3px solid #ea580c !important;
    }

    .stat-label {
        font-size: 8px;
        color: #64748b;
    }

    .stat-number {
        font-size: 17px;
        font-weight: bold;
        margin-top: 2px;
    }

    .section-title {
        font-size: 11px;
        font-weight: bold;
        margin: 8px 0 6px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .data-table thead {
        display: table-header-group;
    }

    .data-table th {
        background-color: #1e3a8a;
        color: white;
        padding: 6px 5px;
        font-size: 8px;
        text-align: left;
        border: 1px solid #1e3a8a;
    }

    .data-table td {
        padding: 4px 5px;
        border: 1px solid #e2e8f0;
        vertical-align: middle;
        font-size: 8px;
        word-wrap: break-word;
    }

    .data-table tbody tr:nth-child(even) {
        background-color: #f8fafc;
    }

    .data-table tr {
        page-break-inside: avoid;
    }

    .poster {
        max-width: 32px;
        max-height: 42px;
    }

    .text-center {
        text-align: center;
    }

    .theme {
        font-weight: bold;
    }

    .status-upcoming {
        color: #15803d;
        background-color: #dcfce7;
        padding: 3px 4px;
        font-size: 7px;
    }

    .status-completed {
        color: #475569;
        background-color: #e2e8f0;
        padding: 3px 4px;
        font-size: 7px;
    }

    .report-note {
        margin-top: 8px;
        color: #64748b;
        font-size: 8px;
        line-height: 1.5;
    }

    .report-footer {
        position: fixed;
        bottom: -23px;
        left: 0;
        right: 0;
        border-top: 1px solid #cbd5e1;
        padding-top: 7px;
        font-size: 8px;
        color: #64748b;
    }
    </style>

</head>

<body>

    <!-- REPORT HEADER -->

    <div class="report-header">

        <div class="brand">
            Tech<span>Workshop.</span>
        </div>

        <div class="brand-tagline">
            Explore Technology. Upgrade Your Skills.
        </div>

    </div>

    <div class="report-title">
        Laporan Data Workshop IT
    </div>

    <div class="report-subtitle">
        Sistem Informasi dan Manajemen Workshop Teknologi
    </div>

    <!-- STUDENT INFORMATION -->

    <table class="information-table">

        <tr>

            <td>

                <div class="info-label">
                    Nama Mahasiswa
                </div>

                <div class="info-value">
                    Dhanil Surya Prawira
                </div>

            </td>

            <td>

                <div class="info-label">
                    NIM
                </div>

                <div class="info-value">
                    251011701244
                </div>

            </td>

        </tr>

        <tr>

            <td>

                <div class="info-label">
                    Mata Kuliah
                </div>

                <div class="info-value">
                    Rekayasa Web
                </div>

            </td>

            <td>

                <div class="info-label">
                    Tanggal Cetak
                </div>

                <div class="info-value">
                    {{ $printedAt->translatedFormat('d F Y') }}
                    - {{ $printedAt->format('H:i') }} WIB
                </div>

            </td>

        </tr>

        <tr>

            <td>

                <div class="info-label">
                    Institusi
                </div>

                <div class="info-value">
                    Universitas Pamulang
                </div>

            </td>

            <td>

                <div class="info-label">
                    Tahun Akademik
                </div>

                <div class="info-value">
                    2026/2027
                </div>

            </td>

        </tr>

    </table>

    <!-- STATISTICS -->

    <table class="statistics-table">

        <tr>

            <td class="stat-blue">

                <div class="stat-label">
                    TOTAL WORKSHOP
                </div>

                <div class="stat-number">
                    {{ $totalWorkshops }}
                </div>

            </td>

            <td class="stat-green">

                <div class="stat-label">
                    WORKSHOP MENDATANG
                </div>

                <div class="stat-number">
                    {{ $upcomingWorkshops }}
                </div>

            </td>

            <td class="stat-orange">

                <div class="stat-label">
                    WORKSHOP SELESAI
                </div>

                <div class="stat-number">
                    {{ $completedWorkshops }}
                </div>

            </td>

        </tr>

    </table>

    <!-- DATA WORKSHOP -->

    <div class="section-title">
        Daftar Data Workshop IT
    </div>

    <table class="data-table">

        <thead>

            <tr>

                <th style="width: 5%">ID</th>

                <th style="width: 9%">Gambar</th>

                <th style="width: 24%">Tema Workshop</th>

                <th style="width: 13%">Pembicara</th>

                <th style="width: 13%">Lokasi</th>

                <th style="width: 10%">Tanggal</th>

                <th style="width: 16%">Penyelenggara</th>

                <th style="width: 10%">Status</th>

            </tr>

        </thead>

        <tbody>

            @forelse($workshops as $workshop)

                <tr>

                    <td class="text-center">
                        {{ $workshop->id_workshop }}
                    </td>

                    <td class="text-center">

    @php
        $disk = \Illuminate\Support\Facades\Storage::disk('public');

        $imageSrc = null;

        if (!empty($workshop->gambar)) {

            $imagePath = $disk->path($workshop->gambar);

            if (is_file($imagePath) && is_readable($imagePath)) {

                $imageInfo = getimagesize($imagePath);

                $allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                ];

                if ($imageInfo && in_array($imageInfo['mime'], $allowedTypes, true)) {

                    $imageSrc = 'data:' . $imageInfo['mime'] . ';base64,' .
                        base64_encode(file_get_contents($imagePath));

                }
            }
        }
    @endphp

    @if($imageSrc)

        <img src="{{ $imageSrc }}"
             class="poster"
             alt="Poster">

    @else

        Tidak tersedia

    @endif
                    </td>

                    <td class="theme">
                        {{ $workshop->tema }}
                    </td>

                    <td>
                        {{ $workshop->pembicara }}
                    </td>

                    <td>
                        {{ $workshop->lokasi }}
                    </td>

                    <td>
                        {{ $workshop->tanggal->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $workshop->penyelenggara }}
                    </td>

                    <td class="text-center">

                        @if($workshop->tanggal->toDateString() >= $today)

                            <span class="status-upcoming">
                                Mendatang
                            </span>

                        @else

                            <span class="status-completed">
                                Selesai
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">
                        Belum ada data workshop.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <!-- REPORT NOTES -->

    <div class="report-note">

        <strong>Catatan:</strong>

        Laporan ini dihasilkan secara otomatis berdasarkan data
        yang tersimpan dalam database TechWorkshop pada waktu
        pencetakan. Status workshop ditentukan berdasarkan
        tanggal pelaksanaan.

        <br>

        Data workshop merupakan data simulasi untuk keperluan
        Ujian Akhir Semester Rekayasa Web.

    </div>

    <!-- FOOTER -->

    <div class="report-footer">

        TechWorkshop | Universitas Pamulang |
        Generated by TechWorkshop System

    </div>

</body>
</html>