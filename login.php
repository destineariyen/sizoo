<?php
session_start();
require_once 'config/db.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

// If the user was redirected here from a protected page (tried to access
// the dashboard / tambah-hewan / etc. without logging in first), show why.
if (isset($_SESSION['flash_error'])) {
    $error = $_SESSION['flash_error'];
    unset($_SESSION['flash_error']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan Password tidak boleh kosong!';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Set session data
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header('Location: index.php');
                exit;
            } else {
                $error = 'Username atau Password salah!';
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan database: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - siZoo Zoo Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="login-page">

        <!-- Left: illustrated zoo panel -->
        <div class="login-visual">
            <div class="login-visual-top">
                <div class="logo-mark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                    </svg>
                </div>
                <span class="wordmark">siZoo Management</span>
            </div>

            <div class="login-visual-mid">
                <h1>Kelola Kebun Binatang dengan Lebih Mudah</h1>
                <p>Satu dashboard untuk memantau data hewan, kandang, dan aktivitas harian kebun binatang secara
                    real-time.</p>
                <ul class="login-visual-features">
                    <li>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        Kelola data hewan &amp; kandang
                    </li>
                    <li>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        Pantau statistik populasi spesies
                    </li>
                </ul>
            </div>

            <!-- Decorative zoo scene illustration (original flat-line art) -->
            <div class="login-visual-scene">
                <svg viewBox="0 0 500 220" xmlns="http://www.w3.org/2000/svg">
                    <!-- sun -->
                    <circle cx="430" cy="46" r="26" fill="#FF8C42" opacity="0.85" />
                    <!-- rolling ground -->
                    <path d="M0 170 C 90 140, 180 190, 280 160 C 360 138, 430 175, 500 150 L 500 220 L 0 220 Z"
                        fill="rgba(255,255,255,0.10)" />
                    <path d="M0 190 C 100 165, 220 205, 340 178 C 400 165, 460 195, 500 180 L 500 220 L 0 220 Z"
                        fill="rgba(255,255,255,0.16)" />

                    <!-- palm tree -->
                    <g transform="translate(40,60)" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"
                        stroke-linejoin="round" fill="none" opacity="0.9">
                        <path d="M20 130 L20 60" />
                        <path d="M20 62 C 4 50, -6 34, 2 18" />
                        <path d="M20 62 C 34 48, 46 34, 42 16" />
                        <path d="M20 62 C 10 44, 10 30, 20 14" />
                        <path d="M20 62 C 30 44, 30 30, 20 14" />
                    </g>

                    <!-- giraffe (simple flat silhouette) -->
                    <g transform="translate(150,40)" fill="none" stroke="#FFFFFF" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round" opacity="0.95">
                        <path d="M18 20 L14 100" />
                        <path d="M14 100 C 14 112, 6 112, 6 124" />
                        <path d="M14 100 C 14 112, 24 112, 24 124" />
                        <circle cx="18" cy="12" r="7" />
                        <path d="M14 6 L11 -2 M22 6 L25 -2" />
                        <path d="M25 16 L34 22" />
                        <circle cx="9" cy="60" r="1.6" fill="#FFFFFF" stroke="none" />
                        <circle cx="19" cy="76" r="1.6" fill="#FFFFFF" stroke="none" />
                    </g>

                    <!-- elephant (simple flat silhouette) -->
                    <g transform="translate(250,78)" fill="none" stroke="#FFFFFF" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round" opacity="0.95">
                        <path d="M10 40 C -6 40, -6 14, 14 10 C 34 4, 60 12, 62 30 C 63 40, 56 46, 48 46 L 46 62" />
                        <path d="M18 46 L16 62" />
                        <path d="M32 48 L31 62" />
                        <path d="M12 24 C 4 26, 0 34, 4 44" />
                        <circle cx="46" cy="20" r="1.6" fill="#FFFFFF" stroke="none" />
                        <path d="M58 22 L66 18" />
                    </g>

                    <!-- small bush -->
                    <g transform="translate(340,148)" fill="rgba(255,255,255,0.18)" stroke="none">
                        <circle cx="0" cy="10" r="14" />
                        <circle cx="18" cy="6" r="18" />
                        <circle cx="38" cy="12" r="12" />
                    </g>
                </svg>
            </div>
        </div>

        <!-- Right: login form -->
        <div class="login-form-side">
            <div class="login-form-card">

                <div class="mobile-logo">
                    <div class="logo-mark">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                        </svg>
                    </div>
                    <span class="wordmark">siZoo Management</span>
                </div>

                <div class="login-header">
                    <h2>Selamat Datang 👋</h2>
                    <p>Silakan masuk ke akun Anda</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <span>
                            <?php echo htmlspecialchars($error); ?>
                        </span>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                            placeholder="Masukkan username" required autofocus autocomplete="username">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Masukkan password" required autocomplete="current-password">
                    </div>

                    <button type="submit" class="btn btn-success btn-block" style="margin-top: 10px;">
                        Mulai Kelola
                    </button>
                </form>

                <div class="login-footnote">&copy;
                    <?php echo date('Y'); ?> siZoo Management System
                </div>
            </div>
        </div>

    </div>
</body>

</html>