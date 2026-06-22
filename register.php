<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – UserPanel</title>
    <meta name="description" content="Create a new UserPanel account.">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Dark Mode Toggle -->
    <button class="theme-toggle" id="themeToggle" title="Toggle dark mode" aria-label="Toggle dark mode">🌙</button>

    <div class="auth-wrapper">
        <div class="auth-card fade-in">
            <div class="text-center mb-4">
                <div class="logo-icon mx-auto">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14 3L5 7v7c0 5.25 3.85 10.15 9 11.33C19.15 24.15 23 19.25 23 14V7L14 3z"
                            fill="rgba(255,255,255,0.25)" />
                        <path d="M14 3L5 7v7c0 5.25 3.85 10.15 9 11.33C19.15 24.15 23 19.25 23 14V7L14 3z"
                            stroke="rgba(255,255,255,0.9)" stroke-width="1.8" stroke-linejoin="round" fill="none" />
                        <circle cx="14" cy="12" r="3" fill="white" />
                        <path d="M9 20c0-2.76 2.24-5 5-5s5 2.24 5 5" stroke="white" stroke-width="1.8"
                            stroke-linecap="round" fill="none" />
                    </svg>
                </div>
                <h1 class="auth-title">Create account</h1>
                <p class="auth-subtitle">Fill in your details to get started</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-warning mb-3">⚠️ Could not create account. Please try again.</div>
            <?php endif ?>

            <form action="_actions/create.php" method="post">
                <div class="mb-3">
                    <label class="form-label" for="reg-name">Full Name</label>
                    <input type="text" name="name" id="reg-name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="reg-email">Email address</label>
                    <input type="email" name="email" id="reg-email" class="form-control" placeholder="you@example.com"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="reg-phone">Phone</label>
                    <input type="text" name="phone" id="reg-phone" class="form-control" placeholder="+1 234 567 8900"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="reg-address">Address</label>
                    <textarea name="address" id="reg-address" class="form-control" placeholder="Your address…"
                        required></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="reg-password">Password</label>
                    <input type="password" name="password" id="reg-password" class="form-control"
                        placeholder="Min. 6 characters" required>
                </div>
                <button type="submit" class="w-100 btn btn-primary btn-lg">Create Account</button>
            </form>

            <p class="text-center mt-4 mb-0" style="font-size:.875rem;color:var(--text-muted)">
                Already have an account? <a href="index.php" style="color:var(--primary);font-weight:600">Sign in</a>
            </p>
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