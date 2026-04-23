<?php
 $pageTitle = 'Courses — Octave Infosys';
include 'header.php';

 $jsonFile = __DIR__ . '/courses.json';
 $courses = file_exists($jsonFile) ? (json_decode(file_get_contents($jsonFile), true) ?: []) : [];

 $catColors = [
    'Web Development'    => '#7c3aed',
    'Data Science'       => '#0ea5e9',
    'Mobile Development' => '#34d399',
    'Cloud & DevOps'     => '#f97316',
    'Digital Marketing'  => '#ec4899',
    'Design'             => '#22d3ee',
];
 $catEmojis = [
    'Web Development'    => '💻',
    'Data Science'       => '📊',
    'Mobile Development' => '📱',
    'Cloud & DevOps'     => '☁️',
    'Digital Marketing'  => '📈',
    'Design'             => '🎨',
];

// Category filter
 $activeFilter = $_GET['category'] ?? 'all';
 $filtered = $activeFilter === 'all' ? $courses : array_filter($courses, fn($c) => $c['category'] === $activeFilter);
 $categories = array_values(array_unique(array_column($courses, 'category')));
?>

<main>
    <section style="padding:140px 0 80px;position:relative;z-index:1;">
        <div class="container">
            <!-- Header -->
            <div class="text-center mb-5">
                <p><span class="section-label">Learn &amp; Grow</span></p>
                <h2 class="section-title">Professional Training Courses</h2>
                <p style="color:#6b7280;font-size:15px;max-width:560px;margin:0 auto;">
                    Industry-oriented courses designed by experts. Learn at your own pace and build job-ready skills.
                </p>
            </div>

            <!-- Filter tabs -->
            <?php if (!empty($categories)): ?>
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    <a href="courses.php" class="course-filter-btn <?= $activeFilter === 'all' ? 'active' : '' ?>">All Courses</a>
                    <?php foreach ($categories as $cat):
                        $color = $catColors[$cat] ?? '#7c3aed';
                        $emoji = $catEmojis[$cat] ?? '📚';
                    ?>
                        <a href="courses.php?category=<?= urlencode($cat) ?>"
                           class="course-filter-btn <?= $activeFilter === $cat ? 'active' : '' ?>"
                           <?= $activeFilter === $cat ? 'style="--fc:' . $color . '"' : '' ?>>
                            <?= $emoji ?> <?= $cat ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Count -->
            <div class="mb-4" style="font-size:13px;color:#6b7280;">
                Showing <?= count($filtered) ?> course<?= count($filtered) !== 1 ? 's' : '' ?>
                <?php if ($activeFilter !== 'all'): ?>
                    in <strong style="color:#a78bfa;"><?= htmlspecialchars($activeFilter) ?></strong>
                    <a href="courses.php" style="color:#7c3aed;margin-left:8px;">✕ Clear</a>
                <?php endif; ?>
            </div>

            <!-- Course cards — PHP foreach, zero hardcoded HTML -->
            <?php if (empty($filtered)): ?>
                <div class="text-center py-5" style="color:#6b7280;">
                    <p style="font-size:48px;margin-bottom:12px;">📭</p>
                    <p>No courses in this category yet.</p>
                    <a href="courses.php" class="btn--outline mt-3" style="padding:10px 24px;font-size:14px;">View All</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php
                    $delays = ['', 'reveal--delay-1', 'reveal--delay-2'];
                    $i = 0;
                    foreach ($filtered as $course):
                        $color = $catColors[$course['category']] ?? '#7c3aed';
                        $emoji = $catEmojis[$course['category']] ?? '📚';
                        $i++;
                    ?>
                        <div class="col-md-6 col-lg-4 reveal <?= $delays[$i % 3] ?>">
                            <div class="card course-card border-0">
                                <div class="course-card__bar" style="background:linear-gradient(90deg,<?= $color ?>,<?= $color ?>80);"></div>
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="course-cat-badge" style="background:<?= $color ?>15;color:<?= $color ?>;border:1px solid <?= $color ?>30;"><?= $emoji ?> <?= $course['category'] ?></span>
                                        <span class="course-level-badge"><?= $course['level'] ?></span>
                                    </div>
                                    <h5 class="course-card__title"><?= $course['title'] ?></h5>
                                    <p class="course-card__desc"><?= $course['description'] ?></p>
                                    <div class="d-flex align-items-center gap-3 mb-4" style="font-size:13px;color:#6b7280;">
                                        <span class="d-flex align-items-center gap-1">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            <?= $course['duration'] ?>
                                        </span>
                                        <span class="d-flex align-items-center gap-1">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 20h.01"/><path d="M7 20v-4"/><path d="M12 20v-8"/><path d="M17 20V8"/><path d="M22 4v16"/></svg>
                                            <?= $course['level'] ?>
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <span style="font-size:11px;color:#6b7280;">Price</span>
                                            <div class="course-price">₹<?= number_format($course['price']) ?></div>
                                        </div>
                                        <button class="btn-add-cart" onclick="addToCart(<?= $course['id'] ?>)" data-course-id="<?= $course['id'] ?>">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Bottom CTA -->
            <div class="cta-band mt-5">
                <div class="cta-band__inner p-5 reveal">
                    <h2 class="cta-band__title">Can't Decide?</h2>
                    <p class="cta-band__sub mx-auto">Talk to our counselors and get a personalized learning path based on your career goals.</p>
                    <a href="contact.php" class="btn--primary">
                        Get Free Counseling
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<script>window.ALL_COURSES = <?= json_encode($courses, JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="js/cart.js"></script>
<?php include 'footer.php'; ?>