@extends('layouts.public')

@section('title', 'Explore Technology. Upgrade Your Skills.')

@section('content')

<!-- HERO SECTION -->

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <div class="hero-badge">

                    <i class="bi bi-lightning-charge-fill"></i>

                    TECHNOLOGY & DIGITAL LEARNING

                </div>

                <h1>
                    Explore Technology.<br>
                    <span>Upgrade Your Skills.</span>
                </h1>

                <p class="hero-description">
                    Temukan berbagai workshop teknologi, tingkatkan
                    keterampilan digital, dan eksplorasi pengetahuan baru
                    untuk menghadapi perkembangan dunia teknologi.
                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="#workshops" class="btn btn-hero-primary">

                        Explore Workshop

                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                    <a href="#about" class="btn btn-hero-secondary">

                        Tentang Kami

                    </a>

                </div>

            </div>

            <div class="col-lg-5">

                <div class="hero-visual">

                    <div class="hero-code-window">

                        <div class="code-window-header">

                            <div class="window-dots">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <small>techworkshop.js</small>

                        </div>

                        <div class="code-window-body">

                            <div class="code-line code-comment">
                                // Your learning journey
                            </div>

                            <div class="code-line">

                                <span class="code-purple">const</span>

                                skills = {

                            </div>

                            <div class="code-line ps-4">
                                webDevelopment:
                                <span class="code-green">true</span>,
                            </div>

                            <div class="code-line ps-4">
                                artificialIntelligence:
                                <span class="code-green">true</span>,
                            </div>

                            <div class="code-line ps-4">
                                cyberSecurity:
                                <span class="code-green">true</span>,
                            </div>

                            <div class="code-line ps-4">
                                uiuxDesign:
                                <span class="code-green">true</span>
                            </div>

                            <div class="code-line">};</div>

                            <br>

                            <div class="code-line code-comment">
                                // Start exploring today
                            </div>

                            <div class="code-line">

                                <span class="code-blue">
                                    console.log
                                </span>

                                (<span class="code-yellow">'Hello, Future!'</span>);

                            </div>

                        </div>

                    </div>

                    <div class="floating-label floating-top">

                        <i class="bi bi-code-square"></i>

                        Learn.

                    </div>

                    <div class="floating-label floating-bottom">

                        <i class="bi bi-rocket-takeoff"></i>

                        Build. Grow.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- STATISTICS -->

<section class="statistics-section">

    <div class="container">

        <div class="statistics-wrapper">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="public-stat">

                        <div class="public-stat-icon">
                            <i class="bi bi-calendar-event"></i>
                        </div>

                        <div>

                            <h3>{{ $totalWorkshops }}</h3>

                            <p>Total Workshop</p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="public-stat">

                        <div class="public-stat-icon green">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <div>

                            <h3>{{ $upcomingWorkshops }}</h3>

                            <p>Workshop Mendatang</p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="public-stat">

                        <div class="public-stat-icon orange">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <div>

                            <h3>{{ $completedWorkshops }}</h3>

                            <p>Workshop Selesai</p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- WORKSHOP COLLECTION -->

<section class="workshop-section section-padding" id="workshops">

    <div class="container">

        <div class="section-heading text-center">

            <span class="section-label">
                EXPLORE OUR WORKSHOPS
            </span>

            <h2>Temukan Workshop Pilihanmu</h2>

            <p>
                Eksplorasi berbagai topik teknologi dan temukan
                workshop yang sesuai dengan minatmu.
            </p>

        </div>

        <!-- SEARCH & FILTER -->

        <div class="filter-panel mb-5">

            <div class="row g-3">

                <div class="col-lg-8">

                    <div class="input-group">

                        <span class="input-group-text bg-white">

                            <i class="bi bi-search"></i>

                        </span>

                        <input type="text"
                               id="searchWorkshop"
                               class="form-control"
                               placeholder="Cari tema, pembicara, atau lokasi workshop...">

                    </div>

                </div>

                <div class="col-lg-4">

                    <select id="statusFilter" class="form-select">

                        <option value="all">
                            Semua Workshop
                        </option>

                        <option value="upcoming">
                            Workshop Mendatang
                        </option>

                        <option value="completed">
                            Workshop Selesai
                        </option>

                    </select>

                </div>

            </div>

        </div>

        <!-- WORKSHOP CARDS -->

        <div class="row g-4" id="workshopGrid">

            @forelse($workshops as $workshop)

                @php
                    $status = $workshop->tanggal->lt(today())
                        ? 'completed'
                        : 'upcoming';
                @endphp

                <div class="col-md-6 col-lg-4 workshop-item"

                     data-status="{{ $status }}"

                     data-search="{{ $workshop->tema }} {{ $workshop->pembicara }} {{ $workshop->lokasi }} {{ $workshop->penyelenggara }}">

                    <article class="workshop-card">

                        <div class="workshop-poster">

                            <img src="{{ asset('storage/' . $workshop->gambar) }}"
                                 alt="{{ $workshop->tema }}"
                                 loading="lazy">

                            @if($status === 'upcoming')

                                <span class="workshop-status upcoming">

                                    <i class="bi bi-calendar-event"></i>

                                    Mendatang

                                </span>

                            @else

                                <span class="workshop-status completed">

                                    <i class="bi bi-check-circle"></i>

                                    Selesai

                                </span>

                            @endif

                        </div>

                        <div class="workshop-body">

                            <div class="workshop-category">
                                TECHNOLOGY WORKSHOP
                            </div>

                            <h3>{{ $workshop->tema }}</h3>

                            <div class="workshop-info">

                                <p>

                                    <i class="bi bi-person"></i>

                                    {{ $workshop->pembicara }}

                                </p>

                                <p>

                                    <i class="bi bi-calendar3"></i>

                                    {{ $workshop->tanggal->translatedFormat('d F Y') }}

                                </p>

                                <p>

                                    <i class="bi bi-geo-alt"></i>

                                    {{ $workshop->lokasi }}

                                </p>

                            </div>

                            <hr>

                            <a href="{{ route('workshop.detail', $workshop) }}"
                               class="workshop-detail-link">

                                Lihat Detail

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <i class="bi bi-calendar-x display-4 text-secondary"></i>

                    <h5 class="mt-3">Belum ada workshop</h5>

                    <p class="text-secondary">
                        Informasi workshop akan segera tersedia.
                    </p>

                </div>

            @endforelse

        </div>

        <div id="noResults" class="text-center py-5 d-none">

            <i class="bi bi-search display-4 text-secondary"></i>

            <h5 class="mt-3">Workshop tidak ditemukan</h5>

            <p class="text-secondary">
                Coba gunakan kata kunci atau filter yang berbeda.
            </p>

        </div>

    </div>

</section>

<!-- ABOUT SECTION -->

<section class="about-section section-padding" id="about">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">

                <div class="about-visual">

                    <i class="bi bi-code-square"></i>

                    <h3>Learn. Build. Grow.</h3>

                    <p>Technology for a better future.</p>

                </div>

            </div>

            <div class="col-lg-7">

                <span class="section-label">
                    ABOUT TECHWORKSHOP
                </span>

                <h2 class="about-title">
                    Belajar Teknologi.<br>
                    Bangun Masa Depan.
                </h2>

                <p class="about-description">

                    TechWorkshop merupakan platform informasi workshop
                    teknologi yang dirancang untuk mempermudah akses
                    terhadap kegiatan pembelajaran dan pengembangan
                    keterampilan digital.

                </p>

                <div class="about-feature">

                    <div class="feature-icon">
                        <i class="bi bi-lightbulb"></i>
                    </div>

                    <div>

                        <h6>Explore Knowledge</h6>

                        <p>
                            Temukan berbagai topik teknologi yang menarik.
                        </p>

                    </div>

                </div>

                <div class="about-feature">

                    <div class="feature-icon">
                        <i class="bi bi-laptop"></i>
                    </div>

                    <div>

                        <h6>Develop Digital Skills</h6>

                        <p>
                            Tingkatkan kemampuan melalui pembelajaran teknologi.
                        </p>

                    </div>

                </div>

                <div class="about-feature">

                    <div class="feature-icon">
                        <i class="bi bi-globe"></i>
                    </div>

                    <div>

                        <h6>Accessible Information</h6>

                        <p>
                            Akses informasi workshop kapan saja tanpa login.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection

@push('scripts')

<script>
    const searchInput = document.getElementById('searchWorkshop');
    const statusFilter = document.getElementById('statusFilter');

    const workshopItems = document.querySelectorAll('.workshop-item');

    const noResults = document.getElementById('noResults');

    function filterWorkshops() {

        const keyword = searchInput.value.toLowerCase().trim();

        const selectedStatus = statusFilter.value;

        let visibleItems = 0;

        workshopItems.forEach(function (item) {

            const searchData = item.dataset.search.toLowerCase();

            const status = item.dataset.status;

            const matchSearch = searchData.includes(keyword);

            const matchStatus =
                selectedStatus === 'all' ||
                selectedStatus === status;

            const visible = matchSearch && matchStatus;

            item.classList.toggle('d-none', !visible);

            if (visible) {
                visibleItems++;
            }

        });

        noResults.classList.toggle(
            'd-none',
            visibleItems > 0 || workshopItems.length === 0
        );

    }

    searchInput.addEventListener('input', filterWorkshops);

    statusFilter.addEventListener('change', filterWorkshops);
</script>

@endpush