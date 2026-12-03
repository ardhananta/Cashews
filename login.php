<?php
/**
 * Login Page - Cashoes
 */

session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password harus diisi.';
    } else {
        require_once __DIR__ . '/data/users.php';

        $found = false;
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                $found = true;
                if (password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user'] = $user['username'];
                    $_SESSION['name'] = $user['name'];
                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Password salah.';
                }
                break;
            }
        }

        if (!$found) {
            $error = 'Username tidak ditemukan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Cashoes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">

    <div class="login-wrapper">
        <div class="login-visual">
            <img src="assets/img/jordan-style.jpg" alt="Sepatu bersih terawat Cashoes">
            <div class="login-visual-caption">
                <strong>Perawatan Sepatu Profesional</strong>
                <span>Pesan layanan cuci sepatu langsung lewat WhatsApp dalam hitungan menit.</span>
            </div>
        </div>

        <div class="login-card">
            <div class="login-logo">
                <div class="login-brand">
                    <div class="nav-logo-mark">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                    <span>Cashoes</span>
                </div>
                <h1>Masuk ke Akun</h1>
                <p>Silakan login untuk melihat layanan dan membuat pesanan.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-circle-exclamation"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form" autocomplete="off">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-input"
                        placeholder="Masukkan username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Masuk
                </button>
            </form>

            <div class="login-footer">
                Akun demo: <strong>admin</strong> / <strong>admin123</strong>
            </div>
        </div>
    </div>

</body>
</html>
