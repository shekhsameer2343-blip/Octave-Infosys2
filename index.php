<?php
// index.php — Main page

// ---- PHP Services Array (Task 6) ----
$services = [
    [
        'icon'  => '💻',
        'num'   => '01',
        'title' => 'Software Development',
        'desc'  => 'Custom scalable solutions built with modern frameworks to streamline your business operations and accelerate digital transformation.',
        'color' => 'violet',
    ],
    [
        'icon'  => '📈',
        'num'   => '02',
        'title' => 'Digital Marketing',
        'desc'  => 'Data-driven SEO, SEM, and social media strategies to amplify your brand\'s digital presence and drive qualified traffic.',
        'color' => 'sky',
    ],
    [
        'icon'  => '🛡️',
        'num'   => '03',
        'title' => 'IT Consultancy',
        'desc'  => 'Strategic technology roadmaps and infrastructure audits to ensure your business stays ahead with reliable, future-ready systems.',
        'color' => 'emerald',
    ],
    [
        'icon'  => '🌐',
        'num'   => '04',
        'title' => 'Web Development',
        'desc'  => 'Responsive websites, e-commerce platforms, CMS solutions, and PWAs built for performance, accessibility, and conversions.',
        'color' => 'amber',
    ],
    [
        'icon'  => '📱',
        'num'   => '05',
        'title' => 'Mobile App Development',
        'desc'  => 'Native iOS/Android and cross-platform apps using React Native and Flutter with polished UI/UX and app store optimization.',
        'color' => 'rose',
    ],
    [
        'icon'  => '☁️',
        'num'   => '06',
        'title' => 'Cloud Solutions',
        'desc'  => 'AWS, Azure, and Google Cloud migrations with DevOps pipelines, containerization, and infrastructure cost optimization.',
        'color' => 'cyan',
    ],
];

include 'header.php';
?>

<!-- ==================== OFFER MODAL ==================== -->
<div class="modal-backdrop" id="offerModal" role="dialog" aria-modal="true" aria-label="Special Offer">
    <div class="modal-dialog-custom">
        <button class="modal__close" id="modalClose" aria-label="Close">✕</button>
        <div class="modal__top text-center">
            <div class="modal__badge mx-auto mb-3">
                <span class="modal__badge-dot"></span>
                Limited Time Offer
            </div>
            <div class="modal__offer-tag">30<small>%</small></div>
            <h2 class="modal__top-title">OFF on All IT Services</h2>
            <p class="modal__top-sub">New clients only · Valid this month · No hidden charges</p>
        </div>
        <div class="modal__body">
            <div class="modal__countdown d-flex justify-content-center gap-2 mb-4">
                <div class="countdown-block text-center">
                    <span class="countdown-block__num d-block" id="cd-hours">23</span>
                    <span class="countdown-block__label">Hours</span>
                </div>
                <span class="countdown-sep align-self-center pb-4">:</span>
                <div class="countdown-block text-center">
                    <span class="countdown-block__num d-block" id="cd-mins">59</span>
                    <span class="countdown-block__label">Mins</span>
                </div>
                <span class="countdown-sep align-self-center pb-4">:</span>
                <div class="countdown-block text-center">
                    <span class="countdown-block__num d-block" id="cd-secs">00</span>
                    <span class="countdown-block__label">Secs</span>
                </div>
            </div>
            <div class="modal__perks d-flex flex-column gap-3 mb-4">
                <div class="modal__perk d-flex align-items-center gap-3">
                    <div class="modal__perk-icon flex-shrink-0">💻</div>
                    <span><strong>Software Development</strong> — 30% off on custom builds</span>
                </div>
                <div class="modal__perk d-flex align-items-center gap-3">
                    <div class="modal__perk-icon flex-shrink-0">📈</div>
                    <span><strong>Digital Marketing</strong> — Free 1-month SEO audit included</span>
                </div>
                <div class="modal__perk d-flex align-items-center gap-3">
                    <div class="modal__perk-icon flex-shrink-0">🛡️</div>
                    <span><strong>IT Consultancy</strong> — Free infrastructure assessment</span>
                </div>
            </div>
            <div class="modal__timer mx-auto mb-3">
                <span class="modal__timer-dot"></span>
                Offer expires soon — grab it before it's gone!
            </div>
            <div class="d-flex flex-column gap-2">
                <button class="modal__cta w-100" id="modalCta">🎉 Claim My Offer Now</button>
                <button class="modal__skip w-100" id="modalSkip">No thanks, I'll pay full price</button>
            </div>
        </div>
    </div>
</div>

<main>

    <!-- ==================== HERO ==================== -->
    <section class="hero d-flex align-items-center" id="hero">
        <div class="hero__orb hero__orb--1"></div>
        <div class="hero__orb hero__orb--2"></div>
        <div class="hero__orb hero__orb--3"></div>

        <div class="container">
            <!-- Bootstrap Row + Columns -->
            <div class="row align-items-center gy-5">

                <!-- Left Content -->
                <div class="col-lg-6">
                    <div class="hero__badge mb-4">
                        <span class="hero__badge-icon">🏙️</span>
                        Premier IT Consultancy · Mumbai
                    </div>
                    <h1 class="hero__title mb-4">
                        <span class="hero__title-line">Empowering</span>
                        <span class="hero__title-line">Business via</span>
                        <span class="hero__title-gradient">Digital Excellence</span>
                    </h1>
                    <p class="hero__subtitle mb-4">
                        Octave Infosys is a premier IT consultancy providing cutting-edge software development,
                        digital marketing, and high-performance infrastructure services tailored for growth.
                    </p>
                    <div class="d-flex flex-wrap gap-3 reveal">
                        <a href="#services" class="btn btn-primary-custom">
                            Explore Services
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="contact.php" class="btn btn-outline-custom">Get in Touch</a>
                    </div>
                </div>

                <!-- Right Stats Cards -->
                <div class="col-lg-6 d-none d-lg-block reveal reveal--delay-1">
                    <div class="hero__card-stack">
                        <div class="stat-card stat-card--main mb-3">
                            <div class="stat-card__tag mb-3">
                                <span class="pulse-dot"></span>
                                Active Projects
                            </div>
                            <div class="stat-card__num">200+</div>
                            <div class="stat-card__label">Projects delivered successfully</div>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stat-mini text-center">
                                    <div class="stat-card__num">98%</div>
                                    <div class="stat-card__label">Client Satisfaction</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-mini text-center">
                                    <div class="stat-card__num">8+</div>
                                    <div class="stat-card__label">Years of Expertise</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- /row -->
        </div>
    </section>

    <!-- ==================== SERVICES (PHP Loop — Task 6) ==================== -->
    <section class="services py-5" id="services">
        <div class="services__divider"></div>
        <div class="container">
            <div class="section-header text-center mb-5 reveal">
                <p><span class="section-label">Our Expertise</span></p>
                <h2 class="section-title">End-to-End IT Services</h2>
            </div>

            <!-- Bootstrap Grid — Services rendered via PHP foreach loop -->
            <div class="row g-4">
                <?php foreach ($services as $index => $service):
                    $delay = $index % 3; // cycle 0,1,2 delays
                    $delayClass = $delay > 0 ? " reveal--delay-{$delay}" : "";
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card h-100 reveal<?= $delayClass ?>">
                        <div class="service-icon-wrap service-icon-wrap--<?= htmlspecialchars($service['color']) ?>">
                            <?= $service['icon'] ?>
                        </div>
                        <div class="service-card__num"><?= htmlspecialchars($service['num']) ?></div>
                        <h3 class="service-card__title"><?= htmlspecialchars($service['title']) ?></h3>
                        <p class="service-card__desc"><?= htmlspecialchars($service['desc']) ?></p>
                        <span class="service-card__link">Learn more →</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- ==================== MISSION & VISION ==================== -->
    <section class="mission-vision py-5">
        <div class="container">
            <div class="section-header text-center mb-5 reveal">
                <p><span class="section-label">Who We Are</span></p>
                <h2 class="section-title">Our Purpose &amp; Direction</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="mv-card mv-card--mission h-100 text-center reveal">
                        <div class="mv-card__icon-wrap mx-auto mb-4">&#9889;</div>
                        <h3 class="mv-card__title">Our Mission</h3>
                        <p class="mv-card__text">To deliver innovative, reliable, and user-friendly technology solutions that empower businesses to operate efficiently, innovate rapidly, and achieve true digital transformation through excellence in service.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mv-card mv-card--vision h-100 text-center reveal reveal--delay-1">
                        <div class="mv-card__icon-wrap mx-auto mb-4">&#128065;</div>
                        <h3 class="mv-card__title">Our Vision</h3>
                        <p class="mv-card__text">To be a global leader recognized for providing effective, safe, and high-quality IT infrastructure solutions through a highly professional workforce and standardized procedures.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== GALLERY ==================== -->
    <section class="gallery py-5" id="gallery">
        <div class="container">
            <div class="section-header text-center mb-5 reveal">
                <p><span class="section-label">Our Workspace</span></p>
                <h2 class="section-title">Where Innovation Happens</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="gallery-card reveal">
                        <img src="images/workshop1.png" alt="Modern Workspace"
                             onerror="this.parentElement.querySelector('.gallery-placeholder').style.display='flex'; this.style.display='none'">
                        <div class="gallery-placeholder" style="display:none"><span>🖥️</span><p>Modern Workspace</p></div>
                        <div class="gallery-card__overlay">
                            <h4 class="gallery-card__title">Modern Workspace</h4>
                            <p class="gallery-card__sub">Collaborative environment designed for creativity</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gallery-card reveal reveal--delay-1">
                        <img src="images/workshop2.png" alt="Team Collaboration"
                             onerror="this.parentElement.querySelector('.gallery-placeholder').style.display='flex'; this.style.display='none'">
                        <div class="gallery-placeholder" style="display:none"><span>🤝</span><p>Team Collaboration</p></div>
                        <div class="gallery-card__overlay">
                            <h4 class="gallery-card__title">Team Collaboration</h4>
                            <p class="gallery-card__sub">Agile standups and strategy sessions</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gallery-card reveal reveal--delay-2">
                        <img src="images/workshop3.png" alt="Development Hub"
                             onerror="this.parentElement.querySelector('.gallery-placeholder').style.display='flex'; this.style.display='none'">
                        <div class="gallery-placeholder" style="display:none"><span>⚡</span><p>Development Hub</p></div>
                        <div class="gallery-card__overlay">
                            <h4 class="gallery-card__title">Development Hub</h4>
                            <p class="gallery-card__sub">High-performance tech infrastructure</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== TESTIMONIALS ==================== -->
    <section class="testimonials py-5" id="testimonials">
        <div class="container">
            <div class="section-header text-center mb-5 reveal">
                <p><span class="section-label">Success Stories</span></p>
                <h2 class="section-title">Trusted by Industry Leaders</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card h-100 reveal">
                        <div class="testimonial-stars d-flex gap-1 mb-3">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p>"Octave Infosys transformed our digital strategy. Their professional approach and technical depth are exceptional. We saw a 3x increase in qualified leads within 6 months."</p>
                        <div class="testimonial-user d-flex align-items-center gap-3 pt-3 mt-3 border-top border-white border-opacity-10">
                            <img src="images/client1.jpg" alt="Rajesh Mehta"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                            <div class="testimonial-avatar" style="display:none">RM</div>
                            <div>
                                <h4 class="mb-0">Rajesh Mehta</h4>
                                <span>Director, Global Trade Solutions</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card h-100 reveal reveal--delay-1">
                        <div class="testimonial-stars d-flex gap-1 mb-3">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p>"The software solution they built for us reduced our manual workload by 40%. Highly recommended for any business looking to digitize operations efficiently."</p>
                        <div class="testimonial-user d-flex align-items-center gap-3 pt-3 mt-3 border-top border-white border-opacity-10">
                            <img src="images/client2.jpg" alt="Sneha Kulkarni"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                            <div class="testimonial-avatar" style="display:none">SK</div>
                            <div>
                                <h4 class="mb-0">Sneha Kulkarni</h4>
                                <span>Head of Operations, FinServe India</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="testimonial-card h-100 reveal reveal--delay-2">
                        <div class="testimonial-stars d-flex gap-1 mb-3">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p>"From initial consultation to final deployment, Octave Infosys demonstrated unmatched expertise. Their cloud migration strategy saved us ₹12 lakhs annually."</p>
                        <div class="testimonial-user d-flex align-items-center gap-3 pt-3 mt-3 border-top border-white border-opacity-10">
                            <img src="images/client3.jpg" alt="Amit Patil"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                            <div class="testimonial-avatar" style="display:none">AP</div>
                            <div>
                                <h4 class="mb-0">Amit Patil</h4>
                                <span>CTO, LogiTrans Enterprises</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CTA BAND ==================== -->
    <section class="cta-band py-5">
        <div class="container">
            <div class="cta-band__inner text-center reveal">
                <h2 class="cta-band__title mb-3">Ready to Transform Your Business?</h2>
                <p class="cta-band__sub mx-auto mb-4">Partner with Octave Infosys and drive real growth through technology that works.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="contact.php" class="btn btn-primary-custom">
                        Start a Conversation
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="tel:+912225600000" class="btn btn-outline-custom">📞 Call Us Now</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>
