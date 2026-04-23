<?php
 $pageTitle = 'Admin — Manage Courses';
include 'header.php';

 $jsonFile = __DIR__ . '/courses.json';
 $successMsg = '';
 $errorMsg   = '';

function getCourses($file) {
    if (!file_exists($file)) return [];
    return json_decode(file_get_contents($file), true) ?: [];
}
function saveCourses($file, $courses) {
    file_put_contents($file, json_encode($courses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// DELETE
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $courses = array_values(array_filter(getCourses($jsonFile), fn($c) => $c['id'] !== $id));
    saveCourses($jsonFile, $courses);
    header('Location: admin.php?msg=deleted');
    exit;
}

// ADD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $title       = trim($_POST['title']       ?? '');
    $category    = trim($_POST['category']    ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = trim($_POST['price']       ?? '');
    $duration    = trim($_POST['duration']    ?? '');
    $level       = trim($_POST['level']       ?? '');

    if (!$title || !$category || !$description || !$price || !$duration) {
        $errorMsg = 'All fields except Level are required.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $errorMsg = 'Price must be a valid positive number.';
    } else {
        $courses = getCourses($jsonFile);
        $maxId = array_reduce($courses, fn($m, $c) => max($m, $c['id']), 0);
        $courses[] = [
            'id'          => $maxId + 1,
            'title'       => htmlspecialchars($title),
            'category'    => htmlspecialchars($category),
            'description' => htmlspecialchars($description),
            'price'       => (float)$price,
            'duration'    => htmlspecialchars($duration),
            'level'       => htmlspecialchars($level) ?: 'All Levels'
        ];
        saveCourses($jsonFile, $courses);
        header('Location: admin.php?msg=added');
        exit;
    }
}

if (isset($_GET['msg'])) {
    $msgs = ['added' => 'Course added successfully!', 'deleted' => 'Course deleted.'];
    $successMsg = $msgs[$_GET['msg']] ?? '';
}

 $allCourses = getCourses($jsonFile);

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
?>

<main>
    <section style="padding:140px 0 80px;position:relative;z-index:1;">
        <div class="container">
            <div class="text-center mb-5">
                <p><span class="section-label">Admin Panel</span></p>
                <h2 class="section-title">Manage Courses</h2>
                <p style="color:#6b7280;font-size:15px;max-width:520px;margin:0 auto;">
                    Add, view, or remove courses. Changes reflect instantly on the Courses page.
                </p>
            </div>

            <?php if ($successMsg): ?>
                <div class="alert alert-success d-flex align-items-center gap-3 mb-4 border-0 mx-auto" style="max-width:600px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <?= htmlspecialchars($successMsg) ?>
                </div>
            <?php endif; ?>
            <?php if ($errorMsg): ?>
                <div class="alert alert-danger d-flex align-items-center gap-3 mb-4 border-0 mx-auto" style="max-width:600px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    <?= htmlspecialchars($errorMsg) ?>
                </div>
            <?php endif; ?>

            <div class="row g-5 justify-content-center">
                <!-- ADD FORM -->
                <div class="col-lg-5">
                    <div class="admin-form-card p-4">
                        <h4 class="mb-4" style="font-family:'Sora',sans-serif;font-size:17px;font-weight:600;color:#f3f4f6;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="2" style="display:inline;vertical-align:-3px;margin-right:6px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                            Add New Course
                        </h4>
                        <form method="POST" action="">
                            <input type="hidden" name="add_course" value="1">
                            <div class="mb-3">
                                <label class="form-label">Course Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. React Advanced Concepts" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select category...</option>
                                    <?php foreach ($catColors as $cat => $col): ?>
                                        <option value="<?= $cat ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= $catEmojis[$cat] ?> <?= $cat ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="What will students learn?" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label">Price (₹)</label>
                                    <input type="number" name="price" class="form-control" placeholder="9999" min="1" required value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="duration" class="form-control" placeholder="e.g. 3 Months" required value="<?= htmlspecialchars($_POST['duration'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Level</label>
                                <select name="level" class="form-select">
                                    <option value="Beginner">Beginner</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Advanced">Advanced</option>
                                    <option value="Beginner to Intermediate">Beginner to Intermediate</option>
                                    <option value="Beginner to Advanced">Beginner to Advanced</option>
                                    <option value="All Levels" selected>All Levels</option>
                                </select>
                            </div>
                            <button type="submit" class="btn--primary w-100 justify-content-center">
                                Add Course
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- COURSES LIST -->
                <div class="col-lg-7">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 style="font-family:'Sora',sans-serif;font-size:17px;font-weight:600;color:#f3f4f6;">
                            All Courses
                            <span class="ms-2" style="font-size:13px;color:#6b7280;font-weight:400;"><?= count($allCourses) ?> total</span>
                        </h4>
                        <a href="courses.php" class="btn--outline" style="padding:8px 16px;font-size:13px;">View Public Page →</a>
                    </div>

                    <?php if (empty($allCourses)): ?>
                        <div class="text-center py-5" style="color:#6b7280;">
                            <p style="font-size:48px;margin-bottom:12px;">📭</p>
                            <p>No courses yet. Add your first course!</p>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($allCourses as $c):
                                $color = $catColors[$c['category']] ?? '#7c3aed';
                                $emoji = $catEmojis[$c['category']] ?? '📚';
                            ?>
                                <div class="admin-course-row d-flex align-items-center gap-3 p-3">
                                    <div class="admin-course-icon" style="background:<?= $color ?>20;color:<?= $color ?>;"><?= $emoji ?></div>
                                    <div class="flex-grow-1" style="min-width:0;">
                                        <div class="fw-semibold text-truncate" style="font-size:14px;color:#f3f4f6;"><?= $c['title'] ?></div>
                                        <div style="font-size:12px;color:#6b7280;"><?= $c['category'] ?> · <?= $c['duration'] ?> · ₹<?= number_format($c['price']) ?></div>
                                    </div>
                                    <span class="badge" style="background:<?= $color ?>20;color:<?= $color ?>;font-size:11px;font-weight:500;"><?= $c['level'] ?></span>
                                    <a href="admin.php?delete=<?= $c['id'] ?>" class="admin-delete-btn" onclick="return confirm('Delete this course?')" title="Delete">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>