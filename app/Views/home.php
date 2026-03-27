<?= $this->extend('templates/layout') ?>

<?php
$autorites = $autorites ?? [];
$chiffres = $chiffres ?? ['establishments' => '480', 'teachers' => '11 500', 'students' => '240 000'];
$activitySlides = $activitySlides ?? [];
$news = $news ?? [];
$events = $events ?? [];
$establishments = $establishments ?? [];
$rankedAuthorities = array_values($autorites);
$president = $rankedAuthorities[0] ?? null;
$premierMinistre = $rankedAuthorities[1] ?? null;
$ministre = $rankedAuthorities[2] ?? null;
$secretaireGeneral = $rankedAuthorities[3] ?? null;
$deleguee = $rankedAuthorities[4] ?? null;
$initialsFromName = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $initials = '';
    foreach ($parts as $part) {
        $part = preg_replace('/[^A-Za-z]/', '', $part ?? '');
        if ($part === '') {
            continue;
        }
        $initials .= strtoupper(substr($part, 0, 1));
        if (strlen($initials) >= 2) {
            break;
        }
    }
    return $initials !== '' ? $initials : 'DR';
};
?>

<?= $this->section('head') ?>
<?php if (!empty($establishments)): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="home-hero py-5 py-xl-6">
    <div class="container">
        <div class="row align-items-center g-4 g-xl-5">
            <div class="col-lg-7">
                <div class="hero-tag mb-3"><?= lang('App.Home.title') ?></div>
                <h1 class="display-4 fw-bold mb-3"><?= lang('App.Home.slogan') ?></h1>
                <p class="lead mb-3"><?= lang('App.Home.subtitle') ?></p>
                <p class="hero-intro mb-4"><?= lang('App.Home.intro') ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('resources') ?>" class="btn btn-light btn-lg px-4"><?= lang('App.Home.cta_resources') ?></a>
                    <a href="<?= base_url('services/request-audience') ?>" class="btn btn-outline-light btn-lg px-4"><?= lang('App.Home.cta_services') ?></a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-highlight card border-0 shadow-lg">
                    <div class="card-body p-4 p-xl-5">
                        <h2 class="h5 text-uppercase text-muted mb-4"><?= lang('App.Home.key_figures') ?></h2>
                        <div class="d-grid gap-3">
                            <div class="hero-metric">
                                <span class="hero-metric-value"><?= esc($chiffres['establishments']) ?></span>
                                <span class="hero-metric-label"><?= lang('App.Home.establishments') ?></span>
                            </div>
                            <div class="hero-metric">
                                <span class="hero-metric-value"><?= esc($chiffres['teachers']) ?></span>
                                <span class="hero-metric-label"><?= lang('App.Home.teachers') ?></span>
                            </div>
                            <div class="hero-metric">
                                <span class="hero-metric-value"><?= esc($chiffres['students']) ?></span>
                                <span class="hero-metric-label"><?= lang('App.Home.students') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 py-xl-6 authority-stage-section">
    <div class="container">
        <div class="section-heading text-center mb-4 mb-lg-5">
            <span class="section-kicker"><?= lang('App.Home.authorities_kicker') ?></span>
            <h2 class="section-title"><?= lang('App.Home.authorities') ?></h2>
            <p class="section-copy mx-auto mb-0"><?= lang('App.Home.authorities_intro') ?></p>
        </div>
        <div class="authority-hierarchy authority-pyramid">
            <?php if ($president): ?>
                <div class="row justify-content-center g-4 authority-row authority-row-top">
                    <div class="col-12 col-xl-9">
                        <?php $initials = $initialsFromName((string) ($president['nom'] ?? '')); ?>
                        <article class="card authority-card authority-tier-card authority-tier-1 authority-card-presidential h-100 border-0 shadow-sm">
                            <div class="card-body p-4 p-lg-5">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-4">
                                        <div class="authority-avatar authority-avatar-xl authority-avatar-framed">
                                            <span class="authority-initials"><?= esc($initials) ?></span>
                                            <img src="<?= esc((string) ($president['photo'] ?? '')) ?>" alt="<?= esc((string) ($president['nom'] ?? '')) ?>" class="authority-photo" loading="lazy" onerror="this.onerror=null;this.src='/assets/images/placeholder_officiel.jpg';">
                                        </div>
                                    </div>
                                    <div class="col-lg-8 text-center text-lg-start">
                                        <div class="authority-rank-badge mb-3">01</div>
                                        <h3 class="h2 mb-2"><?= esc((string) ($president['nom'] ?? '')) ?></h3>
                                        <p class="authority-role mb-3"><?= esc((string) ($president['titre'] ?? '')) ?></p>
                                        <p class="authority-quote mb-0">"<?= esc((string) ($president['citation'] ?? '')) ?>"</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            <?php endif; ?>

            <div class="authority-divider"></div>

            <div class="row justify-content-center g-4 authority-row authority-row-middle">
                <?php if ($premierMinistre): ?>
                    <div class="col-12 col-lg-6">
                        <?php $initials = $initialsFromName((string) ($premierMinistre['nom'] ?? '')); ?>
                        <article class="card authority-card authority-tier-card authority-tier-2 h-100 border-0 shadow-sm">
                            <div class="card-body p-4 p-lg-5">
                                <div class="d-flex flex-column flex-md-row gap-4 align-items-center align-items-md-start text-center text-md-start">
                                    <div class="authority-avatar authority-avatar-lg authority-avatar-framed flex-shrink-0">
                                        <span class="authority-initials"><?= esc($initials) ?></span>
                                        <img src="<?= esc((string) ($premierMinistre['photo'] ?? '')) ?>" alt="<?= esc((string) ($premierMinistre['nom'] ?? '')) ?>" class="authority-photo" loading="lazy" onerror="this.onerror=null;this.src='/assets/images/placeholder_officiel.jpg';">
                                    </div>
                                    <div>
                                        <div class="authority-rank-badge mb-3">02</div>
                                        <h3 class="h3 mb-2"><?= esc((string) ($premierMinistre['nom'] ?? '')) ?></h3>
                                        <p class="authority-role mb-3"><?= esc((string) ($premierMinistre['titre'] ?? '')) ?></p>
                                        <p class="authority-quote mb-0">"<?= esc((string) ($premierMinistre['citation'] ?? '')) ?>"</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endif; ?>

                <?php if ($ministre): ?>
                    <div class="col-12 col-lg-6">
                        <?php $initials = $initialsFromName((string) ($ministre['nom'] ?? '')); ?>
                        <article class="card authority-card authority-tier-card authority-tier-2 h-100 border-0 shadow-sm">
                            <div class="card-body p-4 p-lg-5">
                                <div class="d-flex flex-column flex-md-row gap-4 align-items-center align-items-md-start text-center text-md-start">
                                    <div class="authority-avatar authority-avatar-lg authority-avatar-framed flex-shrink-0">
                                        <span class="authority-initials"><?= esc($initials) ?></span>
                                        <img src="<?= esc((string) ($ministre['photo'] ?? '')) ?>" alt="<?= esc((string) ($ministre['nom'] ?? '')) ?>" class="authority-photo" loading="lazy" onerror="this.onerror=null;this.src='/assets/images/placeholder_officiel.jpg';">
                                    </div>
                                    <div>
                                        <div class="authority-rank-badge mb-3">03</div>
                                        <h3 class="h3 mb-2"><?= esc((string) ($ministre['nom'] ?? '')) ?></h3>
                                        <p class="authority-role mb-3"><?= esc((string) ($ministre['titre'] ?? '')) ?></p>
                                        <p class="authority-quote mb-0">"<?= esc((string) ($ministre['citation'] ?? '')) ?>"</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endif; ?>
            </div>

            <div class="authority-divider"></div>

            <div class="row justify-content-center align-items-stretch g-4 authority-row authority-row-base">
                <?php if ($secretaireGeneral): ?>
                    <div class="col-12 col-lg-5">
                        <?php $initials = $initialsFromName((string) ($secretaireGeneral['nom'] ?? '')); ?>
                        <article class="card authority-card authority-tier-card authority-tier-3 h-100 border-0 shadow-sm">
                            <div class="card-body p-4 p-lg-5">
                                <div class="d-flex flex-column flex-sm-row gap-4 align-items-center align-items-sm-start text-center text-sm-start">
                                    <div class="authority-avatar authority-avatar-md authority-avatar-framed flex-shrink-0">
                                        <span class="authority-initials"><?= esc($initials) ?></span>
                                        <img src="<?= esc((string) ($secretaireGeneral['photo'] ?? '')) ?>" alt="<?= esc((string) ($secretaireGeneral['nom'] ?? '')) ?>" class="authority-photo" loading="lazy" onerror="this.onerror=null;this.src='/assets/images/placeholder_officiel.jpg';">
                                    </div>
                                    <div>
                                        <div class="authority-rank-badge mb-3">04</div>
                                        <h3 class="h4 mb-2"><?= esc((string) ($secretaireGeneral['nom'] ?? '')) ?></h3>
                                        <p class="authority-role mb-3"><?= esc((string) ($secretaireGeneral['titre'] ?? '')) ?></p>
                                        <p class="authority-quote mb-0">"<?= esc((string) ($secretaireGeneral['citation'] ?? '')) ?>"</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endif; ?>

                <?php if ($deleguee): ?>
                    <div class="col-12 col-lg-7">
                        <?php $initials = $initialsFromName((string) ($deleguee['nom'] ?? '')); ?>
                        <article class="card authority-card authority-tier-card authority-tier-3 authority-card-featured h-100 border-0 shadow-sm">
                            <div class="card-body p-4 p-lg-5">
                                <div class="row g-4 align-items-center">
                                    <div class="col-md-4">
                                        <div class="authority-avatar authority-avatar-xl authority-avatar-framed">
                                            <span class="authority-initials"><?= esc($initials) ?></span>
                                            <img src="<?= esc((string) ($deleguee['photo'] ?? '')) ?>" alt="<?= esc((string) ($deleguee['nom'] ?? '')) ?>" class="authority-photo" loading="lazy" onerror="this.onerror=null;this.src='/assets/images/placeholder_officiel.jpg';">
                                        </div>
                                    </div>
                                    <div class="col-md-8 text-center text-md-start">
                                        <div class="authority-rank-badge authority-rank-badge-featured mb-3">05</div>
                                        <h3 class="h3 mb-2"><?= esc((string) ($deleguee['nom'] ?? '')) ?></h3>
                                        <p class="authority-role mb-3"><?= esc((string) ($deleguee['titre'] ?? '')) ?></p>
                                        <p class="authority-quote mb-0">"<?= esc((string) ($deleguee['citation'] ?? '')) ?>"</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($activitySlides)): ?>
<section class="py-5 py-xl-6 home-showcase-section">
    <div class="container">
        <div class="section-heading text-center text-lg-start mb-4 mb-lg-5">
            <span class="section-kicker"><?= lang('App.Home.activities_kicker') ?></span>
            <h2 class="section-title"><?= lang('App.Home.activities_title') ?></h2>
            <p class="section-copy mb-0"><?= lang('App.Home.activities_intro') ?></p>
        </div>
        <div id="homeActivityCarousel" class="carousel slide showcase-carousel" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-indicators showcase-indicators">
                <?php foreach ($activitySlides as $index => $slide): ?>
                    <button
                        type="button"
                        data-bs-target="#homeActivityCarousel"
                        data-bs-slide-to="<?= $index ?>"
                        class="<?= $index === 0 ? 'active' : '' ?>"
                        aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                        aria-label="<?= esc(lang('App.Home.activities_indicator')) ?> <?= $index + 1 ?>"
                    ></button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner">
                <?php foreach ($activitySlides as $index => $slide): ?>
                    <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>">
                        <article class="showcase-slide">
                            <div class="row g-0 align-items-stretch">
                                <div class="col-lg-7">
                                    <div class="showcase-media">
                                        <img
                                            src="<?= esc((string) ($slide['image'] ?? '')) ?>"
                                            alt="<?= esc(lang((string) ($slide['alt_key'] ?? 'App.Home.activities_title'))) ?>"
                                            class="showcase-image"
                                            loading="lazy"
                                        >
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="showcase-content">
                                        <span class="showcase-chip"><?= lang('App.Home.activities_label') ?></span>
                                        <h3 class="showcase-title"><?= esc(lang((string) ($slide['title_key'] ?? 'App.Home.activities_title'))) ?></h3>
                                        <p class="showcase-text"><?= esc(lang((string) ($slide['text_key'] ?? 'App.Home.activities_intro'))) ?></p>
                                        <div class="showcase-meta">
                                            <span><?= lang('App.Home.activities_source') ?></span>
                                            <a href="<?= esc((string) ($slide['source_url'] ?? '#')) ?>" target="_blank" rel="noopener noreferrer">
                                                <?= esc((string) ($slide['source_label'] ?? '')) ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev showcase-control" type="button" data-bs-target="#homeActivityCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden"><?= lang('App.Common.previous') ?></span>
            </button>
            <button class="carousel-control-next showcase-control" type="button" data-bs-target="#homeActivityCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden"><?= lang('App.Common.next') ?></span>
            </button>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="py-5 bg-light-subtle">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-stretch">
            <div class="col-lg-7">
                <article class="welcome-panel h-100">
                    <h2 class="section-title mb-3"><?= lang('App.Home.welcome') ?></h2>
                    <p class="lead mb-4"><?= lang('App.Home.welcome_text') ?></p>
                    <p class="mb-0 fw-semibold"><?= lang('App.Home.welcome_signature') ?></p>
                    <p class="text-success fw-medium mb-0"><?= lang('App.Home.welcome_position') ?></p>
                </article>
            </div>
            <div class="col-lg-5">
                <div class="d-grid gap-4 h-100">
                    <article class="portrait-panel">
                        <img
                            src="/assets/images/deleguee_thamar_eboa.jpg"
                            alt="<?= esc(lang('App.Home.welcome_signature')) ?>"
                            class="welcome-photo"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='/assets/images/placeholder_officiel.jpg';"
                        >
                    </article>
                    <article class="events-panel h-100">
                        <h2 class="h4 mb-3"><?= lang('App.Home.upcoming_events') ?></h2>
                        <?php if (!empty($events)): ?>
                            <div class="d-grid gap-3">
                                <?php foreach ($events as $event): ?>
                                    <div class="event-item">
                                        <div class="event-date"><?= esc((string) ($event['date_debut'] ?? '')) ?></div>
                                        <div class="fw-semibold"><?= esc((string) ($event['title'] ?? '')) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0"><?= lang('App.Home.no_events') ?></p>
                        <?php endif; ?>
                    </article>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($news)): ?>
<section class="py-5 py-xl-6">
    <div class="container">
        <h2 class="section-title text-center mb-4 mb-lg-5"><?= lang('App.Home.news') ?></h2>
        <div class="row g-4">
            <?php foreach ($news as $n): ?>
                <?php
                $content = trim(strip_tags((string) ($n['content'] ?? '')));
                if (mb_strlen($content) > 170) {
                    $content = mb_substr($content, 0, 170) . '...';
                }
                ?>
                <div class="col-sm-6 col-xl-3">
                    <article class="card news-card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 d-flex flex-column">
                            <h3 class="h5 mb-3"><?= esc((string) ($n['title'] ?? '')) ?></h3>
                            <p class="text-muted mb-4"><?= esc($content) ?></p>
                            <a href="<?= base_url('news/' . ($n['slug'] ?? $n['id'])) ?>" class="btn btn-outline-success mt-auto"><?= lang('App.Common.read_more') ?></a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="py-5 bg-light-subtle">
    <div class="container">
        <h2 class="section-title text-center mb-4"><?= lang('App.Home.quick_access') ?></h2>
        <div class="row g-3 g-lg-4 justify-content-center">
            <div class="col-6 col-md-4 col-xl-2">
                <a href="<?= base_url('resources') ?>" class="quick-link-card h-100">
                    <span class="quick-link-title"><?= lang('App.Nav.resources') ?></span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="<?= base_url('services/request-audience') ?>" class="quick-link-card h-100">
                    <span class="quick-link-title"><?= lang('App.Nav.request_audience') ?></span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="<?= base_url('services/track-file') ?>" class="quick-link-card h-100">
                    <span class="quick-link-title"><?= lang('App.Nav.track_file') ?></span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="<?= base_url('dashboard') ?>" class="quick-link-card h-100">
                    <span class="quick-link-title"><?= lang('App.Nav.dashboard') ?></span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="<?= base_url('map') ?>" class="quick-link-card h-100">
                    <span class="quick-link-title"><?= lang('App.Nav.map') ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($establishments)): ?>
<section class="py-5 py-xl-6">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
            <div>
                <h2 class="section-title mb-2"><?= lang('App.Home.map_title') ?></h2>
                <p class="text-muted mb-0"><?= lang('App.Home.map_description') ?></p>
            </div>
            <a href="<?= base_url('map') ?>" class="btn btn-outline-success"><?= lang('App.Home.view_full_map') ?></a>
        </div>
        <div id="mini-map" class="rounded-4 overflow-hidden shadow-sm"></div>
    </div>
</section>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!empty($establishments)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            var map = L.map('mini-map', { scrollWheelZoom: false }).setView([4.0511, 9.7672], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            var markers = <?= json_encode(array_map(static function ($e): array {
                return [
                    'lat' => (float) $e['latitude'],
                    'lng' => (float) $e['longitude'],
                    'nom' => (string) $e['nom'],
                    'type' => (string) ($e['type'] ?? ''),
                    'departement' => (string) ($e['departement'] ?? ''),
                ];
            }, $establishments), JSON_UNESCAPED_UNICODE) ?>;
            markers.forEach(function (m) {
                L.marker([m.lat, m.lng])
                    .addTo(map)
                    .bindPopup('<strong>' + m.nom + '</strong><br>' + m.type + ' - ' + m.departement);
            });
        })();
    </script>
<?php endif; ?>
<?= $this->endSection() ?>
