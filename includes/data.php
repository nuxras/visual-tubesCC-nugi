<?php
/**
 * Data yang ditampilkan di halaman.
 *
 * TODO (Veraldo): ganti isi get_anggota() dengan query ke MariaDB. Bentuk
 * array yang dikembalikan harus tetap sama. Tidak perlu htmlspecialchars di
 * sini; escaping dilakukan di halaman tampilan.
 */

declare(strict_types=1);

/**
 * @return array<int, array{nama: string, nim: string, peran: string}>
 */
function get_anggota(): array
{
    // TODO (Veraldo): contoh query pengganti
    //   SELECT nama, nim, peran FROM anggota ORDER BY id
    return [
        ['nama' => 'Nugraha Ade Mulyana',            'nim' => '102022400263', 'peran' => 'Jaringan & Tampilan'],
        ['nama' => 'Veraldo Bahriansyah',            'nim' => '102022400180', 'peran' => 'Web Server 1 & Login'],
        ['nama' => 'I Gede Satriya Pradnya Wiguna',  'nim' => '102022400173', 'peran' => 'Database Server'],
        ['nama' => 'Nico Digdaya Agis',              'nim' => '102022400212', 'peran' => 'Web Server 2 & Load Balancer'],
        ['nama' => 'Rafly Zulfikar AlKautsar',       'nim' => '102022400192', 'peran' => 'Pengujian & Analisis'],
    ];
}
