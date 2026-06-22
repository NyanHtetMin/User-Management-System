<?php
include("vendor/autoload.php");
use Libs\Database\MySQL;
use Libs\Database\Userstable;
use Helpers\Auth;

$auth = Auth::check();
$table = new Userstable(new MySQL());

// Pagination & search config
$perPage = 10;
$search = trim($_GET['search'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$total = $table->getCount($search);
$pages = (int) ceil($total / $perPage);
$users = $table->getFiltered($search, $perPage, $offset);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users – UserPanel</title>
    <meta name="description" content="Admin panel to manage, search, and paginate users.">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Dark Mode Toggle -->
    <button class="theme-toggle" id="themeToggle" title="Toggle dark mode" aria-label="Toggle dark mode">🌙</button>

    <!-- Header -->
    <header class="page-header">
        <div class="inner">
            <a href="admin.php" class="brand">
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
                </span> UserPanel <span style="font-weight:400;color:var(--text-muted);font-size:.9rem;">/ Admin</span>
            </a>
            <nav class="nav-links">
                <a href="profile.php" class="btn btn-sm btn-outline-primary" style="display:inline-flex;align-items:center;gap:.35rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back to Profile
                </a>
                <a href="_actions/logout.php" style="color:#ef4444;">Logout</a>
            </nav>
        </div>
    </header>

    <div class="content-wrap">

        <!-- Page title row -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4 fade-in">
            <div>
                <h1 class="mb-0" style="font-size:1.6rem;font-weight:700;">Manage Users</h1>
                <div style="color:var(--text-muted);font-size:.875rem;margin-top:.2rem;">
                    <?= $total ?> total user<?= $total !== 1 ? 's' : '' ?>
                    <?= $search ? ' matching <strong>' . htmlspecialchars($search) . '</strong>' : '' ?>
                </div>
            </div>

            <!-- Search form -->
            <form method="GET" action="admin.php" class="d-flex align-items-center gap-2">
                <div class="search-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="M21 21l-4.35-4.35" />
                    </svg>
                    <input type="text" name="search" id="admin-search" class="form-control"
                        placeholder="Search name, email or role…" value="<?= htmlspecialchars($search) ?>"
                        style="min-width:240px;">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($search): ?>
                    <a href="admin.php" class="btn btn-outline-primary">Clear</a>
                <?php endif ?>
            </form>
        </div>

        <!-- Users Table -->
        <div class="card fade-in-2">
            <div class="card-body p-0">
                <?php if (empty($users)): ?>
                    <div class="text-center py-5" style="color:var(--text-muted);">
                        <div style="font-size:2.5rem;">🔍</div>
                        <div class="mt-2">No users
                            found<?= $search ? ' for "<strong>' . htmlspecialchars($search) . '</strong>"' : '' ?>.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><span style="color:var(--text-muted);font-size:.8rem;">#<?= $user->id ?></span></td>
                                        <td>
                                            <div style="font-weight:500;"><?= htmlspecialchars($user->name) ?></div>
                                        </td>
                                        <td style="color:var(--text-muted);font-size:.875rem;">
                                            <?= htmlspecialchars($user->email) ?></td>
                                        <td style="color:var(--text-muted);font-size:.875rem;">
                                            <?= htmlspecialchars($user->phone ?? '—') ?></td>
                                        <td>
                                            <?php if ($user->value == 1): ?>
                                                <span class="badge bg-secondary"><?= htmlspecialchars($user->role) ?></span>
                                            <?php elseif ($user->value == 2): ?>
                                                <span class="badge bg-primary"><?= htmlspecialchars($user->role) ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?= htmlspecialchars($user->role) ?></span>
                                            <?php endif ?>
                                        </td>
                                        <td>
                                            <?php if ($user->suspended): ?>
                                                <span class="badge bg-danger">Suspended</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php endif ?>
                                        </td>
                                        <td>
                                            <?php if ($auth->value > 1): ?>
                                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                                    <!-- Change Role Dropdown -->
                                                    <div class="btn-group dropdown">
                                                        <a href="#" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false">Role</a>
                                                        <div class="dropdown-menu dropdown-menu-dark">
                                                            <a href="_actions/role.php?id=<?= $user->id ?>&role=1"
                                                                class="dropdown-item">👤 User</a>
                                                            <a href="_actions/role.php?id=<?= $user->id ?>&role=2"
                                                                class="dropdown-item">🛡️ Manager</a>
                                                            <a href="_actions/role.php?id=<?= $user->id ?>&role=3"
                                                                class="dropdown-item">⭐ Admin</a>
                                                        </div>
                                                    </div>

                                                    <!-- Suspend / Unsuspend -->
                                                    <?php if ($user->suspended): ?>
                                                        <a href="_actions/unsuspend.php?id=<?= $user->id ?>"
                                                            class="btn btn-sm btn-danger">Unsuspend</a>
                                                    <?php else: ?>
                                                        <a href="_actions/suspend.php?id=<?= $user->id ?>"
                                                            class="btn btn-sm btn-outline-success">Suspend</a>
                                                    <?php endif ?>

                                                    <!-- Delete (not self) -->
                                                    <?php if ($user->id !== $auth->id): ?>
                                                        <a href="_actions/delete.php?id=<?= $user->id ?>"
                                                            class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Delete <?= htmlspecialchars(addslashes($user->name)) ?>? This cannot be undone.')">Delete</a>
                                                    <?php endif ?>
                                                </div>
                                            <?php else: ?>
                                                <span style="color:var(--text-muted);font-size:.8rem;">—</span>
                                            <?php endif ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif ?>
            </div>

            <?php if ($pages > 1): ?>
                <!-- Pagination Footer -->
                <div class="card-body border-top d-flex align-items-center justify-content-between flex-wrap gap-3"
                    style="border-color:var(--border)!important;">
                    <div style="font-size:.875rem;color:var(--text-muted);">
                        Showing <?= $offset + 1 ?>–<?= min($offset + $perPage, $total) ?> of <?= $total ?>
                    </div>
                    <nav aria-label="Admin pagination">
                        <ul class="pagination mb-0">
                            <!-- Previous -->
                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link"
                                    href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">‹</a>
                            </li>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($pages, $page + 2);
                            if ($start > 1): ?>
                                <li class="page-item"><a class="page-link"
                                        href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>">1</a></li>
                                <?php if ($start > 2): ?>
                                    <li class="page-item disabled"><span class="page-link">…</span></li><?php endif ?>
                            <?php endif ?>

                            <?php for ($i = $start; $i <= $end; $i++): ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <a class="page-link"
                                        href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor ?>

                            <?php if ($end < $pages): ?>
                                <?php if ($end < $pages - 1): ?>
                                    <li class="page-item disabled"><span class="page-link">…</span></li><?php endif ?>
                                <li class="page-item"><a class="page-link"
                                        href="?<?= http_build_query(array_merge($_GET, ['page' => $pages])) ?>"><?= $pages ?></a>
                                </li>
                            <?php endif ?>

                            <!-- Next -->
                            <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
                                <a class="page-link"
                                    href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">›</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif ?>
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