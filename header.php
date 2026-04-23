<?php
// header.php — Reusable header component
 $current_page = basename($_SERVER['PHP_SELF']);
 $is_sub_page  = in_array($current_page, ['contact.php', 'courses.php', 'cart.php', 'admin.php']);
 $page_title   = $page_title ?? 'Octave Infosys — Innovating Digital Solutions';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Custom cursor (hidden on touch via CSS) -->
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- Background layers -->
<div class="bg-mesh"></div>
<div class="bg-grid"></div>
<div class="noise"></div>

<!-- ==================== BOOTSTRAP NAVBAR ==================== -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container d-flex align-items-center">

        <!-- Brand / Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 p-0 me-0" href="<?= $is_sub_page ? 'index.php' : '#hero' ?>">
            <img src="images/logo.png" alt="Octave Infosys" class="logo__img"
                 onerror="this.style.display='none'; document.getElementById('logoFallback').style.display='inline-flex'">
            <span class="logo__fallback" id="logoFallback" style="display:none;">
                Octave<span class="text-purple">Infosys</span>
            </span>
        </a>

        <!-- Spacer — pushes hamburger right on mobile -->
        <div class="d-lg-none flex-grow-1"></div>

        <!-- Right-side icons BEFORE hamburger (mobile) -->
        <div class="d-flex align-items-center gap-2 d-lg-none me-2">
            <a href="cart.php" class="nav-icon-btn" aria-label="Cart">
                <i class="bi bi-bag"></i>
                <span class="cart-badge" id="cartBadgeMobile" style="display:none;">0</span>
            </a>
        </div>

        <!-- Bootstrap Hamburger Toggle -->
        <button class="navbar-toggler border-0 p-1" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="toggler-lines">
                <span></span><span></span><span></span>
            </span>
        </button>

        <!-- Collapsible Nav Content -->
        <div class="collapse navbar-collapse" id="navbarContent">

            <!-- Nav Links -->
            <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1 mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>"
                       href="<?= $is_sub_page ? 'index.php' : '#hero' ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $is_sub_page ? 'index.php#services' : '#services' ?>">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'courses.php' ? 'active' : '' ?>" href="courses.php">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $is_sub_page ? 'index.php#gallery' : '#gallery' ?>">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $is_sub_page ? 'index.php#testimonials' : '#testimonials' ?>">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
                </li>
            </ul>

            <!-- Right Actions (desktop) -->
            <div class="d-none d-lg-flex align-items-center gap-3">
                <a href="cart.php" class="nav-icon-btn position-relative" aria-label="Cart">
                    <i class="bi bi-bag"></i>
                    <span class="cart-badge" id="cartBadgeDesktop" style="display:none;">0</span>
                </a>
                <a href="<?= $current_page === 'contact.php' ? '#contact-form' : 'contact.php' ?>" class="btn btn-header">
                    Inquire Now
                </a>
            </div>

            <!-- Mobile-only: CTA button inside menu -->
            <div class="d-lg-none mt-3 pt-3" style="border-top:1px solid rgba(0,0,0,0.06);">
                <a href="<?= $current_page === 'contact.php' ? '#contact-form' : 'contact.php' ?>" class="btn btn-header w-100 justify-content-center">
                    Inquire Now
                </a>
            </div>

        </div>
    </div>
</nav>
<!-- END NAVBAR -->