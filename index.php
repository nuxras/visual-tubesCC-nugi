<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/layout.php';

require_login();

$anggota = get_anggota();

page_start('Menu utama', 'index.php', 'panggung');
?>
            <h1>Halo, <?= e((string) current_user()) ?></h1>
            <p class="pengantar">Muat ulang untuk melihat server berikutnya.</p>

            <div class="menu">
                <a href="anggota.php">
                    <span class="menu-gambar menu-anggota">
<?php foreach ($anggota as $orang): $gambar = gambar_peran($orang['peran']); ?>
                        <span class="latar-<?= e($gambar) ?>"><img src="assets/img/peran-<?= e($gambar) ?>.webp" width="800" height="667" alt=""></span>
<?php endforeach; ?>
                    </span>
                    <span class="menu-judul">Anggota kelompok</span>
                    <span class="menu-isi"><?= e((string) count($anggota)) ?> orang dan bagian yang dikerjakan</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                </a>
                <a href="arsitektur.php">
                    <span class="menu-gambar menu-peta"><img src="assets/img/peta-<?= e((string) server_id()) ?>.webp" width="2000" height="1120" alt=""></span>
                    <span class="menu-judul">Arsitektur</span>
                    <span class="menu-isi">Jalur dari load balancer sampai database</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                </a>
            </div>
<?php
page_end();
