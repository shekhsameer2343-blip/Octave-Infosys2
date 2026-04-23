<?php
// header.php — Reusable header component
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Octave Infosys — Innovating Digital Solutions</title>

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

<!-- Custom cursor (desktop only) -->
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- Background layers -->
<div class="bg-mesh"></div>
<div class="bg-grid"></div>
<div class="noise"></div>

<!-- ==================== BOOTSTRAP NAVBAR ==================== -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">

        <!-- Brand / Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="images/logo.png" alt="Octave Infosys" class="logo__img"
                 onerror="this.style.display='none'; document.getElementById('logoFallback').style.display='inline'">
                    </a>

        <!-- Bootstrap Hamburger Toggle -->
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon-custom">
                <span></span><span></span><span></span>
            </span>
        </button>

        <!-- Collapsible Nav Links -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php#hero">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#services">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#gallery">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#testimonials">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
                </li>
            </ul>
            <a href="contact.php" class="btn btn-header ms-lg-3 mt-2 mt-lg-0">Inquire Now</a>
        </div>
    </div>
</nav>
<!-- END NAVBAR -->
