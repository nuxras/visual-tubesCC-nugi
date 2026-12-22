<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';

if (current_user() !== null) {
    header('Location: index.php');
    exit;
}

$username = '';
$pesan    = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Input selain teks (misalnya username[]=x) dianggap kosong.
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $pesan = 'Username dan password harus diisi.';
    } elseif (attempt_login($username, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $pesan = 'Username atau password salah. Periksa lagi, lalu coba masuk.';
    }
}

page_start('Masuk', 'login.php', 'panggung');
?>
            <div class="masuk">
                <h1>Tugas Besar Komputasi Awan</h1>
                <p class="pengantar">SI-48-08, Telkom University</p>

                <form method="post" action="login.php">
<?php if ($pesan !== ''): ?>
                    <p class="pesan-error" id="pesan-error" role="alert">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5v.5"/></svg>
                        <?= e($pesan) ?>

                    </p>
<?php endif; ?>
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="<?= e($username) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required<?= $username === '' ? ' autofocus' : '' ?><?= $pesan !== '' ? ' aria-invalid="true" aria-describedby="pesan-error"' : '' ?>>

                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required<?= $username !== '' ? ' autofocus' : '' ?><?= $pesan !== '' ? ' aria-invalid="true" aria-describedby="pesan-error"' : '' ?>>

                    <button type="submit">Masuk</button>
                </form>
            </div>
<?php
page_end();
