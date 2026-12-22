<?php
/**
 * Kerangka tampilan yang dipakai semua halaman: penanda server, navigasi,
 * dan escaping. Tidak ada logika login atau database di sini.
 */

declare(strict_types=1);

require_once __DIR__ . '/server.php';
require_once __DIR__ . '/ilustrasi.php';

/** Escape teks sebelum dicetak ke HTML. */
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Memilih ilustrasi untuk seorang anggota berdasarkan kata di perannya.
 * Peran yang tidak dikenal mendapat ilustrasi umum.
 */
function gambar_peran(string $peran): string
{
    $daftar = [
        'Database'     => 'database',
        'Web Server 1' => 'web1',
        'Web Server 2' => 'web2',
        'Pengujian'    => 'pengujian',
    ];
    foreach ($daftar as $kata => $gambar) {
        if (stripos($peran, $kata) !== false) {
            return $gambar;
        }
    }
    return 'tampilan';
}

/**
 * Membuka halaman: <head>, penanda server, dan navigasi.
 *
 * @param string $judul Judul di tab browser
 * @param string $aktif Nama file halaman ini, untuk menandai menu aktif
 * @param string $tata  'panggung' (ilustrasi besar di samping isi) atau 'lebar'
 */
function page_start(string $judul, string $aktif, string $tata = 'lebar'): void
{
    $server = (string) server_id();
    $jam    = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
    $warna  = $server === '2' ? '#ff8a00' : '#1450d2';
    $css    = 'assets/style.css?v=' . (string) @filemtime(dirname(__DIR__) . '/assets/style.css');
    $menu   = [
        'index.php'      => 'Menu',
        'anggota.php'    => 'Anggota',
        'arsitektur.php' => 'Arsitektur',
        'logout.php'     => 'Keluar',
    ];

    // Kumpulkan seluruh halaman dulu, lalu kirim sekaligus di page_end().
    ob_start();
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="<?= e($warna) ?>">
    <title><?= e($judul) ?> | Server <?= e($server) ?> | Tugas Besar Komputasi Awan</title>
    <link rel="icon" type="image/svg+xml" href="assets/server-<?= e($server) ?>.svg">
    <link rel="preload" href="assets/archivo-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e($css) ?>">
</head>
<body class="server-<?= e($server) ?> tata-<?= e($tata) ?>">
    <a class="lompat" href="#isi">Langsung ke isi</a>

    <aside class="penanda" aria-label="Penanda server">
        <p class="penanda-nama">Server <?= e($server) ?></p>
        <p class="penanda-jam">Halaman ini dikirim pukul <time datetime="<?= e($jam->format(DATE_ATOM)) ?>"><?= e($jam->format('H.i.s')) ?></time> WIB</p>
<?php if ($tata === 'panggung'): ?>
        <div class="penanda-gambar">
            <img src="assets/img/panggung-<?= e($server) ?>.webp" width="1720" height="1530" alt="" fetchpriority="high">
<?php ilustrasi_gerak('panggung', (int) $server); ?>
        </div>
<?php endif; ?>
    </aside>

    <div class="konten">
<?php if ($aktif !== 'login.php'): ?>
        <nav class="navigasi" aria-label="Navigasi utama">
            <ul>
<?php foreach ($menu as $file => $label): ?>
                <li><a href="<?= e($file) ?>"<?= $file === $aktif ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>
<?php endif; ?>
        <main id="isi" tabindex="-1">
<?php
}

/** Menutup halaman yang dibuka page_start(). */
function page_end(): void
{
    ?>
        </main>
    </div>
</body>
</html>
<?php
    header('Content-Length: ' . (string) ob_get_length());
    ob_end_flush();
}
