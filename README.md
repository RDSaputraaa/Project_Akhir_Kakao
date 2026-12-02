<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Database SIG Kakao

Database menggunakan koneksi yang diatur di `.env`. Setelah menyiapkan database, jalankan:

```bash
php artisan migrate
php artisan db:seed --class='Database\Seeders\KecamatanSeeder'
```

Seeder mengimpor 229 kecamatan berkode wilayah dari `public/data/kecamatan.geojson`. Empat area yang tidak memiliki kode kecamatan dilewati. Data batas geometri tetap disajikan dari GeoJSON untuk peta.

Tabel `kecamatan` menyimpan kode wilayah, nama kecamatan, kabupaten/kota, dan provinsi. Tabel `produksi_kakao` menyimpan satu baris per kecamatan per tahun: luas tanam (ha), luas panen (ha), produksi (ton), sumber data, dan catatan. Belum ada angka produksi yang dimasukkan; isi hanya menggunakan data dengan sumber yang dapat diverifikasi.

Contoh memasukkan data setelah menjalankan `php artisan tinker`:

```php
$kecamatan = App\Models\Kecamatan::where('kode_kecamatan', '18.01.04')->firstOrFail();

$kecamatan->produksiKakao()->create([
    'tahun' => 2025,
    'luas_tanam_ha' => 120.5,
    'luas_panen_ha' => 110,
    'produksi_ton' => 45.75,
    'sumber_data' => 'Nama sumber data',
]);
```

## Peta Administrasi

Di halaman utama, klik poligon kabupaten/kota untuk melihat kecamatannya. Klik poligon kecamatan untuk melihat desa/kelurahan; breadcrumb di panel dapat digunakan untuk kembali ke tingkat sebelumnya. Layer peta dimuat saat dibutuhkan dari GeoJSON terkompresi di `public/data`.

Peta juga menampilkan 18 titik usulan lokasi perluasan kakao di Kabupaten Way Kanan dari dokumen CPCL Tahun Anggaran 2026. Klik titik untuk melihat nama kelompok, desa, kecamatan, luas lahan, jumlah benih, varietas, dan koordinat. Koordinat DMS dinormalisasi ke derajat desimal; untuk dua entri tanpa tanda lintang selatan, lintang selatan disimpulkan dari lokasi Way Kanan. Data titik disimpan di `public/data/lokasi-kakao.geojson` dan tidak memuat NIK atau nomor telepon.

Layer kedua menampilkan 48 lokasi peremajaan kakao di Kabupaten Lampung Selatan dari tabel Tahun Anggaran 2026, dengan total luas 500 ha. Klik titik untuk melihat kelompok, kecamatan, desa, luas lahan, dan koordinat. Dua kelompok dengan koordinat yang sama ditampilkan bersama dalam satu popup. Data lokasi disimpan di `public/data/lokasi-peremajaan-kakao-lampung-selatan.geojson`; NIK dan nomor telepon tidak dimasukkan. Tujuh titik yang koordinatnya ambigu atau tidak cocok dengan batas administrasi pada peta ditandai untuk diverifikasi. Pengguna mengklarifikasi bahwa komoditas pada tabel adalah kakao.

Kabupaten Lampung Barat memiliki dua layer terpisah dari dokumen Tahun Anggaran 2026: 19 lokasi peremajaan dengan total 500 ha dan 25 lokasi perluasan dengan total 1.400 ha. Layer peremajaan disimpan di `public/data/lokasi-peremajaan-kakao-lampung-barat.geojson`, sedangkan perluasan disimpan di `public/data/lokasi-perluasan-kakao-lampung-barat.geojson`. NIK dan nomor telepon tidak disertakan. Koordinat yang memiliki format ambigu ditandai untuk diverifikasi; satu lokasi peremajaan dengan bujur 140.25936 E tidak ditampilkan sebagai titik sampai koordinat sumber dikonfirmasi. Beberapa titik lain memakai normalisasi yang dicatat pada popup dan tetap perlu diverifikasi.

Layer perluasan kakao Mesuji dari dokumen CPCL Tahun Anggaran 2026 memuat 53 kelompok dengan total 1.200 ha, 1.200.000 benih, dan 15.600 HOK. Data disimpan di `public/data/lokasi-perluasan-kakao-mesuji.geojson`; NIK dan nomor telepon tidak disertakan. Empat koordinat sumber yang tidak valid atau menyimpang tidak dipetakan dan ditandai untuk verifikasi. Dokumen CPCL Mesuji terbitan Juli 2026 memuat 10 kelompok seluas 200 ha tanpa koordinat, sehingga tidak dimasukkan sebagai titik peta.

Sebanyak 15 desa/kelurahan tanpa kode kecamatan pada shapefile tidak dimasukkan ke tampilan bertingkat karena hubungan induknya tidak dapat dipastikan.

## Deploy ke Render dengan Neon

Repository ini menyertakan `Dockerfile` untuk menjalankan Laravel di Render. Container akan menjalankan migrasi dan mengisi tabel kecamatan dari `public/data/kecamatan.geojson` saat mulai. File `.env` lokal tidak dimasukkan ke image.

1. Pastikan perubahan proyek dan seluruh folder `public/data` sudah di-push ke GitHub.
2. Di Render, pilih **New + > Web Service**, hubungkan repository GitHub, lalu pilih **Docker** sebagai runtime.
3. Pada **Environment Variables**, tambahkan:

   | Key | Value |
   | --- | --- |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | Hasil `php artisan key:generate --show` |
   | `APP_URL` | URL aplikasi Render, setelah dibuat |
   | `LOG_CHANNEL` | `stderr` |
   | `DB_CONNECTION` | `pgsql` |
   | `DB_URL` | Connection string Neon; simpan sebagai secret |
   | `SESSION_DRIVER` | `file` |
   | `CACHE_STORE` | `file` |
   | `QUEUE_CONNECTION` | `sync` |

4. Klik **Create Web Service**. Setelah deploy berhasil, buka URL Render untuk memeriksa peta.

Jangan masukkan connection string Neon atau nilai rahasia lainnya ke GitHub maupun file `.env` yang di-commit.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
