<?php
$error = $error ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIKA</title>
    <link rel="stylesheet" href="/sika/assets/css/sika.css">
</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-heading">
            <h1>SIKA</h1>
            <h2>Login Sistem</h2>
            <p>Sistem Informasi Akademik</p>
            <p>Silakan masuk menggunakan NIM, NIDN, atau username Admin.</p>
        </div>

        <?php if ($error !== ''): ?>
            <p class="login-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form class="login-form"
            action="/sika/public/index.php?action=login"
            method="POST">

            <div class="login-group">
                <label for="nim">NIM / NIDN / Username Admin</label>
                <input
                    type="text"
                    id="nim"
                    name="nim"
                    placeholder="Masukkan NIM, NIDN, atau username Admin"
                    required>
            </div>

            <div class="login-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required>

                <div class="password-options">
                    <div class="show-password">
                        <input type="checkbox" id="showPassword">
                        <label for="showPassword">Tampilkan kata sandi</label>
                    </div>

                    <span class="forgot-password">Lupa Kata Sandi?</span>
                </div>
            </div>

            <button type="submit">Login</button>

        </form>

        <p class="login-footer">
            &copy; 2026 SIKA - Sistem Informasi Akademik
        </p>

    </div>

    <script>
        const password = document.getElementById('password');
        const showPassword = document.getElementById('showPassword');

        showPassword.addEventListener('change', function() {
            password.type = this.checked ? 'text' : 'password';
        });
    </script>

</body>

</html>