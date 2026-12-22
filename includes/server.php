<?php
/**
 * Nomor server untuk penanda di setiap halaman.
 */

declare(strict_types=1);

/**
 * Membaca server-id.txt di folder utama. Selain "2", hasilnya selalu 1
 * (termasuk kalau file tidak ada, kosong, atau isinya salah).
 */
function server_id(): int
{
    $file = dirname(__DIR__) . '/server-id.txt';
    $isi  = is_readable($file) ? (string) file_get_contents($file) : '';

    // Buang BOM yang kadang ditambahkan editor Windows.
    $isi = trim(str_replace("\xEF\xBB\xBF", '', $isi));

    return $isi === '2' ? 2 : 1;
}
