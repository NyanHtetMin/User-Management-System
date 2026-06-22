<?php
include("vendor/autoload.php");
use Helpers\Auth;
$auth = Auth::check();
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile – UserPanel</title>
    <meta name="description" content="View and edit your UserPanel profile details.">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Dark Mode Toggle -->
    <button class="theme-toggle" id="themeToggle" title="Toggle dark mode" aria-label="Toggle dark mode">🌙</button>

    <!-- Header -->
    <header class="page-header">
        <div class="inner">
            <a href="profile.php" class="brand">
                <span class="dot">
                    <svg width="16" height="16" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14 3L5 7v7c0 5.25 3.85 10.15 9 11.33C19.15 24.15 23 19.25 23 14V7L14 3z"
                            fill="rgba(255,255,255,0.3)" />
                        <path d="M14 3L5 7v7c0 5.25 3.85 10.15 9 11.33C19.15 24.15 23 19.25 23 14V7L14 3z"
                            stroke="white" stroke-width="2" stroke-linejoin="round" fill="none" />
                        <circle cx="14" cy="12" r="3" fill="white" />
                        <path d="M9 20c0-2.76 2.24-5 5-5s5 2.24 5 5" stroke="white" stroke-width="2"
                            stroke-linecap="round" fill="none" />
                    </svg>
                </span> UserPanel
            </a>
            <nav class="nav-links">
                <?php if ($auth->value > 1): ?>
                    <a href="admin.php">Manage Users</a>
                <?php endif ?>
                <a href="_actions/logout.php" style="color:#ef4444;">Logout</a>
            </nav>
        </div>
    </header>

    <div class="content-wrap">

        <!-- Alerts -->
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success fade-in mb-4">✅ Profile updated successfully.</div>
        <?php endif ?>
        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] === 'name'): ?>
                <div class="alert alert-warning fade-in mb-4">⚠️ Name cannot be empty.</div>
            <?php else: ?>
                <div class="alert alert-warning fade-in mb-4">⚠️ Could not upload file. Please use JPEG or PNG images.</div>
            <?php endif ?>
        <?php endif ?>

        <!-- Profile Header Card -->
        <div class="profile-header-card fade-in">
            <div class="d-flex align-items-center gap-4 flex-wrap">
                <?php if ($auth->photo): ?>
                    <img class="avatar-img" src="_actions/photos/<?= htmlspecialchars($auth->photo) ?>" alt="Profile Photo">
                <?php else: ?>
                    <div class="avatar-circle"><?= strtoupper(substr($auth->name, 0, 1)) ?></div>
                <?php endif ?>
                <div>
                    <h1 class="mb-0 fw-700" style="font-size:1.5rem;"><?= htmlspecialchars($auth->name) ?></h1>
                    <span class="role-badge"><?= htmlspecialchars($auth->role) ?></span>
                    <div class="mt-2" style="font-size:.875rem;color:var(--text-muted);">
                        <?= htmlspecialchars($auth->email) ?></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Info Card -->
            <div class="col-lg-5 fade-in">
                <div class="card h-100">
                    <div class="card-header">📋 Profile Info</div>
                    <div class="card-body">
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-value"><?= htmlspecialchars($auth->email) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Phone</span>
                            <span class="info-value"><?= htmlspecialchars($auth->phone ?: '—') ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Address</span>
                            <span class="info-value"><?= nl2br(htmlspecialchars($auth->address ?: '—')) ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Role</span>
                            <span class="info-value"><?= htmlspecialchars($auth->role) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit & Photo Card -->
            <div class="col-lg-7 fade-in-2">
                <!-- Edit Profile Form -->
                <div class="card mb-4">
                    <div class="card-header">✏️ Edit Profile</div>
                    <div class="card-body">
                        <form action="_actions/update_profile.php" method="post">
                            <div class="mb-3">
                                <label class="form-label" for="edit-name">Full Name</label>
                                <input type="text" name="name" id="edit-name" class="form-control"
                                    value="<?= htmlspecialchars($auth->name) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="edit-phone">Phone</label>
                                <input type="text" name="phone" id="edit-phone" class="form-control"
                                    value="<?= htmlspecialchars($auth->phone ?? '') ?>">
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="edit-address">Address</label>
                                <textarea name="address" id="edit-address"
                                    class="form-control"><?= htmlspecialchars($auth->address ?? '') ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>
                </div>

                <!-- Upload Photo -->
                <div class="card">
                    <div class="card-header">🖼️ Profile Photo</div>
                    <div class="card-body">
                        <form action="_actions/upload.php" method="post" enctype="multipart/form-data">
                            <div class="input-group">
                                <input type="file" name="photo" id="photo-input" class="form-control"
                                    accept="image/jpeg,image/png">
                                <button class="btn btn-outline-primary" type="submit">Upload</button>
                            </div>
                            <div class="mt-2" style="font-size:.8rem;color:var(--text-muted);">JPEG or PNG only.</div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const btn = document.getElementById('themeToggle');
            const html = document.documentElement;
            const saved = localStorage.getItem('theme') || 'light';
            html.setAttribute('data-theme', saved);
            btn.textContent = saved === 'dark' ? '☀️' : '🌙';
            btn.addEventListener('click', function () {
                const current = html.getAttribute('data-theme');
                const next = current === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
                btn.textContent = next === 'dark' ? '☀️' : '🌙';
            });
        })();
    </script>
</body>

</html>