<?php
/**
 * Login dan session.
 *
 * TODO (Veraldo): file ini masih memakai data dummy. Ganti ISI fungsi yang
 * bertanda TODO, tetapi pertahankan nama fungsi, parameter, dan nilai
 * baliknya supaya halaman lain tidak perlu diubah.
 */

declare(strict_types=1);

// TODO (Veraldo): session bawaan PHP disimpan di disk masing-masing server.
// Di belakang load balancer, session dari Server 1 tidak dikenal Server 2,
// jadi pengguna bisa diminta login lagi saat berpindah server. Pilih salah satu:
//   a. aktifkan sticky session di target group load balancer, atau
//   b. simpan session di MariaDB lewat session_set_save_handler().
// Untuk demo pergantian server, pilihan (b) lebih cocok karena sticky session
// membuat refresh selalu kembali ke server yang sama.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        // TODO (Veraldo): tambahkan 'secure' => true kalau situs sudah HTTPS.
    ]);
    session_start();
}

/**
 * Mencoba login. Mengembalikan true kalau berhasil, false kalau gagal.
 */
function attempt_login(string $username, string $password): bool
{
    // TODO (Veraldo): ganti akun dummy ini dengan query ke tabel pengguna di
    // MariaDB (prepared statement), lalu cek password dengan password_verify().
    $cocok = hash_equals('demo', $username) && hash_equals('demo123', $password);

    if (!$cocok) {
        return false;
    }

    // Tetap pertahankan dua baris ini setelah memakai database.
    session_regenerate_id(true);
    $_SESSION['username'] = $username;

    return true;
}

/**
 * Dipanggil di baris awal halaman yang butuh login.
 * Pengunjung yang belum login dialihkan ke login.php.
 */
function require_login(): void
{
    if (current_user() === null) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Menghapus session. Pengalihan halaman dilakukan oleh logout.php.
 */
function logout(): void
{
    $_SESSION = [];

    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $p['path'],
        'domain'   => $p['domain'],
        'secure'   => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => $p['samesite'] ?: 'Lax',
    ]);

    session_destroy();
}

/**
 * Username yang sedang login, atau null. Dipakai tampilan.
 */
function current_user(): ?string
{
    return $_SESSION['username'] ?? null;
}
