# Tugas Besar Komputasi Awan, SI-48-08

Tampilan website untuk demo load balancing. Website yang sama dipasang di dua instance EC2 di belakang load balancer, dengan MariaDB di instance terpisah. Setiap halaman menampilkan nomor server yang menjawab: **Server 1 biru**, **Server 2 oranye**.

![Halaman arsitektur bergantian dijawab Server 1 yang biru dan Server 2 yang oranye](docs/animasi.webp)

PHP polos, HTML, dan CSS. Tanpa framework, build step, atau CDN.

## Tampilan

| Login, dijawab Server 1 | Menu utama, dijawab Server 2 |
| --- | --- |
| ![Halaman login berwarna biru](docs/login.webp) | ![Menu utama berwarna oranye](docs/menu.webp) |

![Lima kartu anggota kelompok](docs/anggota.webp)

Di HP:

![Halaman login, menu, anggota, dan arsitektur di layar HP](docs/hp.webp)

## Menjalankan di lokal

Butuh PHP 7.4 atau lebih baru.

```
php -S localhost:8000
```

Buka <http://localhost:8000/login.php>, lalu masuk dengan akun contoh `demo` / `demo123`.

## Mengatur nomor server

Nomor dibaca dari `server-id.txt` di folder utama. File ini ada di `.gitignore`, jadi harus dibuat sendiri di tiap instance:

```
echo 1 > server-id.txt    # di Web Server 1
echo 2 > server-id.txt    # di Web Server 2
```

Kalau file tidak ada atau isinya bukan `2`, website menampilkan Server 1. Jadi kalau kedua instance tampil sebagai Server 1, periksa file ini di Web Server 2.

Di Windows, buat file ini lewat Notepad atau VS Code dan simpan sebagai UTF-8.

## Struktur file

```
login.php          Form login dan pesan error
index.php          Menu utama
anggota.php        Kartu 5 anggota
arsitektur.php     Diagram load balancer, web server, dan database
logout.php         Menghapus session, kembali ke login
health.php         Membalas "OK" status 200, untuk health check
includes/
  auth.php         Login dan session        (diganti Veraldo)
  data.php         Data anggota             (diganti Veraldo)
  layout.php       Penanda server, navigasi, fungsi e() untuk escaping
  server.php       Membaca server-id.txt
  ilustrasi.php    Animasi di atas gambar: panah, lampu, dan paket data
  gerak.php        Koordinat untuk animasi itu
assets/
  style.css        Semua gaya tampilan
  server-1.svg     Ikon tab Server 1
  server-2.svg     Ikon tab Server 2
  img/             Ilustrasi 3D (WebP): panggung, peta, peran, panah, dan paket
  archivo-latin.woff2   Font Archivo (SIL Open Font License 1.1)
docs/              Gambar untuk README ini, tidak dipakai website
```

## Serah terima untuk Veraldo

Kamu cukup mengubah `includes/auth.php` dan `includes/data.php`. Cari komentar `TODO (Veraldo)`. Selama nama fungsi, parameter, dan nilai baliknya tetap, halaman lain tidak perlu disentuh.

| Fungsi | Harus melakukan |
| --- | --- |
| `attempt_login($username, $password)` | Mengembalikan `true` atau `false`. Kalau berhasil, isi `$_SESSION['username']`. |
| `require_login()` | Mengalihkan ke `login.php` kalau belum login. |
| `logout()` | Menghapus session. |
| `current_user()` | Mengembalikan username yang sedang login, atau `null`. |
| `get_anggota()` | Mengembalikan array berisi `'nama'`, `'nim'`, dan `'peran'` (semua string). |

Yang perlu diperhatikan:

1. **Session di dua server.** Session bawaan PHP tersimpan di disk masing-masing server. Pengguna yang login di Server 1 akan diminta login lagi saat dilayani Server 2. Ada dua pilihan:
   - Simpan session di MariaDB dengan `session_set_save_handler()`. Ini yang disarankan, karena refresh bisa berpindah server saat demo.
   - Aktifkan sticky session di load balancer. Lebih mudah, tetapi refresh akan selalu kembali ke server yang sama.
2. **Password.** Simpan dengan `password_hash()` dan periksa dengan `password_verify()`. Hapus akun `demo`.
3. **Kredensial database.** Jangan ditulis di file yang masuk repo. Pakai environment variable atau file konfigurasi yang ada di `.gitignore`.
4. **Escaping.** Kembalikan data apa adanya dari database. Halaman sudah memanggil `e()`, pembungkus `htmlspecialchars`, saat mencetak.
5. **Tulisan di kolom `peran`.** Nama di diagram dan gambar di kartu anggota dicocokkan dari kata "Load Balancer", "Web Server 1", "Web Server 2", "Database", "Jaringan", dan "Pengujian". Kalau tulisannya diubah, nama di diagram hilang dan kartu memakai gambar umum.

## Health check

Arahkan health check target group ke `/health.php` dengan kode sukses `200`. File ini tidak memanggil login, session, atau database, jadi tetap menjawab `OK` walaupun database mati.
