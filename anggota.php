<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/layout.php';

require_login();

$anggota = get_anggota();

page_start('Anggota kelompok', 'anggota.php');
?>
            <h1>Anggota kelompok</h1>

<?php if ($anggota === []): ?>
            <p class="pengantar">Data anggota belum ada. Isi tabel anggota di database, lalu muat ulang halaman ini.</p>
<?php else: ?>
            <ul class="anggota">
<?php foreach ($anggota as $orang): $gambar = gambar_peran($orang['peran']); ?>
                <li>
                    <div class="anggota-gambar latar-<?= e($gambar) ?>"><img src="assets/img/peran-<?= e($gambar) ?>.webp" width="800" height="667" alt=""></div>
                    <h2><?= e($orang['nama']) ?></h2>
                    <dl>
                        <div><dt>NIM</dt><dd><?= e($orang['nim']) ?></dd></div>
                        <div><dt>Peran</dt><dd class="peran"><?= e($orang['peran']) ?></dd></div>
                    </dl>
                </li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>
<?php
page_end();
