<?php
/**
 * Bagian ilustrasi yang bergerak, ditumpuk tepat di atas gambar diamnya:
 * panah load balancer, lampu server aktif, dan paket data di pipa.
 * Koordinatnya ada di gerak.php.
 */

declare(strict_types=1);

/**
 * @param string $versi 'panggung', 'peta', atau 'peta-hp'
 */
function ilustrasi_gerak(string $versi, int $server): void
{
    static $data = null;
    $data ??= require __DIR__ . '/gerak.php';
    $g = $data[$versi][$server];

    [$lebar, $tinggi] = $g['ukuran'];
    [$kiri, $atas, $l, $t] = $g['panah'];
    $k = $g['kubus'];

    // Tiga ruas dijalankan bergantian dalam satu putaran: masuk ke load
    // balancer, ke web server, lalu ke database.
    $ruas = [
        ['0;0.02;0.24;1', '0;0.02;0.05;0.21;0.24;1'],
        ['0;0.32;0.60;1', '0;0.32;0.35;0.57;0.60;1'],
        ['0;0.68;0.96;1', '0;0.68;0.71;0.93;0.96;1'],
    ];
    ?>
                    <div class="gerak gerak-<?= e($versi) ?>" aria-hidden="true">
                        <span class="panah" style="left:<?= e($kiri) ?>%;top:<?= e($atas) ?>%;width:<?= e($l) ?>%;height:<?= e($t) ?>%;background-image:url(assets/img/panah-<?= e($versi) ?>-<?= e((string) $server) ?>.webp)"></span>
                        <svg viewBox="0 0 <?= e((string) $lebar) ?> <?= e((string) $tinggi) ?>">
<?php foreach ($g['lampu'] as $i => [$x, $y]): ?>
                            <circle class="lampu" cx="<?= e($x) ?>" cy="<?= e($y) ?>" r="<?= e($g['lampu_r']) ?>" style="animation-delay:-<?= e((string) (($i * 7 % 9) * 0.31)) ?>s"/>
<?php endforeach; ?>
<?php foreach ($g['jalur'] as $i => $d): ?>
                            <image class="paket" href="assets/img/paket.webp" width="<?= e($k) ?>" height="<?= e($k) ?>" x="-<?= e((string) ((float) $k / 2)) ?>" y="-<?= e((string) ((float) $k / 2)) ?>" opacity="0">
                                <animateMotion begin="1.5s" dur="3.6s" repeatCount="indefinite" calcMode="linear" keyPoints="0;0;1;1" keyTimes="<?= e($ruas[$i][0]) ?>" path="<?= e($d) ?>"/>
                                <animate attributeName="opacity" begin="1.5s" dur="3.6s" repeatCount="indefinite" values="0;0;1;1;0;0" keyTimes="<?= e($ruas[$i][1]) ?>"/>
                            </image>
<?php endforeach; ?>
                        </svg>
                    </div>
<?php
}
