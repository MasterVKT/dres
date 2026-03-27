<!DOCTYPE html>
<html lang="<?= esc(service('request')->getLocale()) ?>">
<head>
    <meta charset="utf-8">
    <title><?= esc($title ?? lang('App.Home.title')) ?> - DRES Littoral</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/custom.css">
    <?= $this->renderSection('head') ?>
</head>
<body class="site-shell">
<?php
$request = service('request');
$currentLocale = $request->getLocale();
$baseCurrentUrl = current_url();
$queryParams = $request->getGet();
unset($queryParams['lang']);
$frQuery = http_build_query(array_merge($queryParams, ['lang' => 'fr']));
$enQuery = http_build_query(array_merge($queryParams, ['lang' => 'en']));
$langFrUrl = $baseCurrentUrl . ($frQuery !== '' ? '?' . $frQuery : '');
$langEnUrl = $baseCurrentUrl . ($enQuery !== '' ? '?' . $enQuery : '');
?>

    <header class="site-header sticky-top">
        <div class="top-ribbon">
            <div class="container d-flex justify-content-between align-items-center">
                <small class="top-ribbon-text"><?= lang('App.Footer.ministry') ?></small>
                <div class="language-switch" role="group" aria-label="Language switcher">
                    <a class="btn btn-sm <?= $currentLocale === 'fr' ? 'btn-light active' : 'btn-outline-light' ?>" href="<?= esc($langFrUrl) ?>"><?= lang('App.Lang.fr') ?></a>
                    <a class="btn btn-sm <?= $currentLocale === 'en' ? 'btn-light active' : 'btn-outline-light' ?>" href="<?= esc($langEnUrl) ?>"><?= lang('App.Lang.en') ?></a>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-xxl navbar-dark main-navbar shadow-sm">
            <div class="container-fluid container-xxl px-3 px-xxl-4">
                <a class="navbar-brand brand-lockup" href="<?= base_url('/') ?>">
                    <img
                        src="/assets/images/armoiries_cameroun.png"
                        alt="Armoiries du Cameroun"
                        class="brand-logo"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='grid';"
                    >
                    <span class="brand-emblem brand-emblem-fallback">DRES</span>
                    <span class="brand-text-wrap">
                        <span class="brand-name">DRES Littoral</span>
                        <span class="brand-subtitle d-none d-xxl-block"><?= lang('App.Home.subtitle') ?></span>
                    </span>
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarMain">
                    <ul class="navbar-nav nav-main mx-xxl-auto mb-3 mb-xxl-0">
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>"><?= lang('App.Nav.home') ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>"><?= lang('App.Nav.about') ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('news') ?>"><?= lang('App.Nav.news') ?></a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="<?= base_url('resources') ?>" id="resourcesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= lang('App.Nav.resources') ?></a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="resourcesDropdown">
                                <li><a class="dropdown-item" href="<?= base_url('resources/pedagogiques') ?>"><?= lang('App.Nav.resources_pedagogical') ?></a></li>
                                <li><a class="dropdown-item" href="<?= base_url('resources/administratives') ?>"><?= lang('App.Nav.resources_administrative') ?></a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('map') ?>"><?= lang('App.Nav.map') ?></a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= lang('App.Nav.services') ?></a>
                            <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="servicesDropdown">
                                <li><a class="dropdown-item" href="<?= base_url('services/request-audience') ?>"><?= lang('App.Nav.request_audience') ?></a></li>
                                <li><a class="dropdown-item" href="<?= base_url('services/track-file') ?>"><?= lang('App.Nav.track_file') ?></a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('faq') ?>"><?= lang('App.Nav.faq') ?></a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('contact') ?>"><?= lang('App.Nav.contact') ?></a></li>
                    </ul>

                    <ul class="navbar-nav auth-links gap-2">
                        <?php if (session()->has('user_id')): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>"><?= lang('App.Nav.dashboard') ?></a></li>
                            <?php if (in_array(session()->get('role'), ['admin', 'service_personnel'], true)): ?>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('admin') ?>"><?= lang('App.Nav.admin') ?></a></li>
                            <?php endif; ?>
                            <li class="nav-item"><a class="btn btn-outline-light btn-sm px-3" href="<?= base_url('logout') ?>"><?= lang('App.Nav.logout') ?></a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>"><?= lang('App.Nav.login') ?></a></li>
                            <li class="nav-item"><a class="btn btn-light btn-sm px-3" href="<?= base_url('register') ?>"><?= lang('App.Nav.register') ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <?php if (session()->has('user_id') && (int) (session()->get('profile_is_complete') ?? 0) !== 1): ?>
        <div class="profile-lock-banner">
            <div class="container d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 py-3">
                <span><?= lang('App.Profile.completion_locked_message') ?></span>
                <a href="<?= base_url('dashboard/profile') ?>" class="btn btn-sm btn-light"><?= lang('App.Profile.title') ?></a>
            </div>
        </div>
    <?php endif; ?>

    <main class="site-main">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer mt-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-6">
                    <h2 class="h5 footer-title mb-3">DRES Littoral</h2>
                    <p class="mb-2"><?= lang('App.Footer.institution') ?></p>
                    <p class="small mb-0 text-light-emphasis"><?= lang('App.Footer.ministry') ?></p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <h3 class="h6 footer-title mb-3"><?= lang('App.Footer.quick_links') ?></h3>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a class="footer-link" href="<?= base_url('news') ?>"><?= lang('App.Nav.news') ?></a></li>
                        <li><a class="footer-link" href="<?= base_url('resources') ?>"><?= lang('App.Nav.resources') ?></a></li>
                        <li><a class="footer-link" href="<?= base_url('map') ?>"><?= lang('App.Nav.map') ?></a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <h3 class="h6 footer-title mb-3"><?= lang('App.Footer.contact_us') ?></h3>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a class="footer-link" href="<?= base_url('services/request-audience') ?>"><?= lang('App.Nav.request_audience') ?></a></li>
                        <li><a class="footer-link" href="<?= base_url('services/track-file') ?>"><?= lang('App.Nav.track_file') ?></a></li>
                        <li><a class="footer-link" href="<?= base_url('contact') ?>"><?= lang('App.Nav.contact') ?></a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-light border-opacity-10 my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small text-light-emphasis">
                <span>&copy; <?= date('Y') ?> DRES Littoral. <?= lang('App.Footer.rights') ?></span>
                <span><?= lang('App.Home.slogan') ?></span>
            </div>
        </div>
    </footer>

    <script src="/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
