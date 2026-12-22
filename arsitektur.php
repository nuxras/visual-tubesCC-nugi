<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/layout.php';

require_login();

$aktif   = server_id();
$anggota = get_anggota();

/** Mencari nama anggota yang perannya memuat kata tertentu. */
$penanggung_jawab = static function (string $kata) use ($anggota): string {
    foreach ($anggota as $orang) {
        if (stripos($orang['peran'], $kata) !== false) {
            return $orang['nama'];
        }
    }
    return '';
};

$status = static fn (int $nomor): string => $nomor === $aktif ? 'Menjawab halaman ini' : 'Tidak dilewati kali ini';

$label = [
    ['kamu', 'Kamu',          'Membuka website ini',                    ''],
    ['lb',   'Load Balancer', 'Memilih server untuk tiap permintaan',   $penanggung_jawab('Load Balancer')],
    ['web1', 'Web Server 1',  $status(1),                               $penanggung_jawab('Web Server 1')],
    ['web2', 'Web Server 2',  $status(2),                               $penanggung_jawab('Web Server 2')],
    ['db',   'Database',      'MariaDB, dipakai kedua web server',      $penanggung_jawab('Database')],
];

// Dua peran ini bukan mesin, jadi hanya tampil kalau ada orangnya.
$pendukung = [
    ['jaringan', 'Jaringan & Tampilan',  'Pipa penghubung semua mesin',  $penanggung_jawab('Jaringan')],
    ['uji',      'Pengujian & Analisis', 'Menguji dari sisi pengunjung', $penanggung_jawab('Pengujian')],
];
foreach ($pendukung as $baris) {
    if ($baris[3] !== '') {
        $label[] = $baris;
    }
}

page_start('Arsitektur', 'arsitektur.php');
?>
            <h1>Arsitektur</h1>
            <p class="pengantar">Pipa putih adalah jalur yang baru saja kamu lewati.</p>

            <div class="peta">
                <div class="peta-gambar">
                <picture>
                    <source media="(max-width: 59.99rem)" srcset="assets/img/peta-hp-<?= e((string) $aktif) ?>.webp" width="900" height="1400">
                    <img src="assets/img/peta-<?= e((string) $aktif) ?>.webp" width="2000" height="1120" alt="Diagram: pengunjung masuk ke load balancer, diteruskan ke Web Server <?= e((string) $aktif) ?>, lalu ke database. Web Server <?= e((string) (3 - $aktif)) ?> tidak dilewati.">
                </picture>

<?php ilustrasi_gerak('peta', $aktif); ?>
<?php ilustrasi_gerak('peta-hp', $aktif); ?>

                <span class="tanda tanda-kamu" aria-hidden="true">Kamu</span>
                <span class="tanda tanda-lb" aria-hidden="true">Load Balancer</span>
                <span class="tanda tanda-db" aria-hidden="true">Database</span>
                </div>

                <ul>
<?php foreach ($label as [$kelas, $judul, $isi, $nama]): ?>
                    <li class="label label-<?= e($kelas) ?><?= $kelas === 'web' . $aktif ? ' label-aktif' : '' ?>">
                        <strong><?= e($judul) ?></strong>
                        <span><?= e($isi) ?></span>
<?php if ($nama !== ''): ?>
                        <span class="label-nama"><?= e($nama) ?></span>
<?php endif; ?>
                    </li>
<?php endforeach; ?>
                </ul>
            </div>
<?php
page_end();
