<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# WebGIS Dinamis Sebaran & Pemantauan Kakao Provinsi Lampung

Aplikasi Sistem Informasi Geografis (WebGIS) berbasis **Laravel + Leaflet + PostgreSQL/MySQL** untuk memetakan sebaran kelompok tani penerima program peremajaan dan perluasan kakao di Provinsi Lampung, lengkap dengan pemantauan indeks vegetasi (**NDVI**) dan curah hujan (**CHIRPS**) runtun waktu 10 periode (`2026-01` s.d. `2026-10`).

- **Link Hosting:** *(isi dengan URL Render setelah deploy)*
- **Repository GitHub:** https://github.com/RDSaputraaa/Project_Akhir_Kakao

## Fitur Utama

1. **5 Peta Tematik (P1–P5) dengan Simbologi Sesuai Sifat Data & Legenda Dinamis:**
   - **P1 · Sebaran Program Kakao (Nominal/Kategori):** Membedakan titik lokasi program peremajaan & perluasan per kabupaten.
   - **P2 · Indeks Vegetasi NDVI (Choropleth/Rasio):** Gradasi hijau berdasarkan nilai NDVI Sentinel-2 per wilayah sesuai periode terpilih.
   - **P3 · Curah Hujan CHIRPS (Choropleth/Rasio):** Gradasi biru berdasarkan curah hujan bulanan (mm) per wilayah sesuai periode terpilih.
   - **P4 · Luas Lahan Bantuan (Simbol Proporsional):** Ukuran titik menyesuaikan luas lahan bantuan (`ha`).
   - **P5 · Kepadatan & Status Verifikasi (Analisis Spasial):** Choropleth total luas bantuan per wilayah serta status verifikasi koordinat lapangan.
2. **Data Dinamis & Runtun Waktu (`2026-01` s.d. `2026-10`):**
   - Admin dapat menambah, mengubah, dan menghapus **lokasi kakao** (`/admin/locations`) maupun **data runtun waktu NDVI & CHIRPS** (`/admin/climate-indices`).
   - Penambahan periode baru (misalnya `2026-11`) melalui halaman admin langsung memperbarui pilihan periode dan tampilan peta P2/P3.
3. **Analisis Spasial:**
   - **Point-in-Polygon:** Menghitung jumlah titik kakao dan total luas lahan (`ha`) di dalam batas kabupaten, kecamatan, atau desa yang diklik.
   - **Analisis Radius / Buffer:** Menggambar lingkaran radius (`5 km`, `10 km`, `25 km`, `50 km`) dari titik klik untuk menghitung jumlah poktan, luas lahan, dan jumlah benih di dalam radius.
4. **Navigasi Wilayah Bertingkat:** Drill-down interaktif Provinsi → Kabupaten/Kota → Kecamatan → Desa/Kelurahan dengan pencarian dan breadcrumb.

## Sumber Data

1. **Batas Administrasi Indonesia (Kabupaten, Kecamatan, Desa):** [BIG / Inageoportal](https://tanahair.indonesia.go.id/)
2. **Data Lokasi Program Kakao (CPCL Tahun Anggaran 2026):** Dinas Perkebunan / Kementerian Pertanian RI
3. **Indeks Vegetasi (NDVI):** [Copernicus Sentinel-2 SR Harmonized](https://developers.google.com/earth-engine/datasets/catalog/COPERNICUS_S2_SR_HARMONIZED) via Google Earth Engine (`2026-01` s.d. `2026-10`)
4. **Curah Hujan Bulanan:** [UCSB CHIRPS Daily](https://developers.google.com/earth-engine/datasets/catalog/UCSB-CHG_CHIRPS_DAILY) via Google Earth Engine (`2026-01` s.d. `2026-09`)
5. **Data Digitasi Sendiri:** Poligon sampel area CPCL hasil digitasi di QGIS (`cpcl_poligon.gpkg`)
6. **Peta Dasar:** [OpenStreetMap](https://www.openstreetmap.org/copyright)

## Cara Instalasi Lokal

1. Clone repository dan masuk ke folder proyek:
   ```bash
   git clone https://github.com/RDSaputraaa/Project_Akhir_Kakao.git
   cd Project_Akhir_Kakao
   composer install
   ```
2. Salin `.env.example` menjadi `.env`, atur koneksi database (`DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan admin:create
   php artisan serve
   ```
3. Skema SQL juga tersedia langsung di [`database/sql/sig_kakao_schema.sql`](database/sql/sig_kakao_schema.sql).

## Screenshot

> *(Tambahkan screenshot halaman utama peta P1–P5, analisis radius, dan halaman admin di sini sebelum pengumpulan final)*

---

## Database SIG Kakao

Database menggunakan koneksi yang diatur di `.env`. Setelah menyiapkan database, jalankan migrasi dan isi data awal:

```bash
php artisan migrate
php artisan db:seed
php artisan admin:create
```

Seeder memuat lokasi kakao awal dari GeoJSON di `public/data`. Data batas geometri kabupaten, kecamatan, dan desa disajikan langsung dari GeoJSON untuk peta. Seeder lokasi mencatat sumber impor agar menjalankan seeder lagi tidak menimpa perubahan atau menghidupkan kembali data yang telah dihapus.

Perintah `php artisan admin:create` akan meminta nama, email, dan kata sandi admin secara interaktif; kata sandi tidak disimpan di repository. Tidak ada pendaftaran publik. Masuk dari tombol **Kelola lokasi** di halaman peta. Akun non-admin tidak dapat mengakses halaman pengelolaan.

Halaman pengelolaan menyediakan tambah, ubah, hapus, pencarian, dan filter program/kabupaten. Setiap lokasi menyimpan nama kelompok, program, wilayah, luas, jumlah benih, varietas, HOK, koordinat, sumber, dan catatan verifikasi. Pada formulir tambah/ubah, kabupaten/kota dan kecamatan dipilih dari daftar berjenjang; pilihan kecamatan mengikuti kabupaten/kota yang dipilih. Klik peta atau geser marker untuk mengisi koordinat, atau masukkan latitude dan longitude secara manual. Keduanya harus diisi berpasangan dan berada dalam rentang yang valid. Tanpa koordinat, lokasi tetap tersimpan tetapi tidak ditampilkan sebagai titik peta.

## Peta Administrasi

Di halaman utama, klik poligon kabupaten/kota untuk melihat kecamatannya. Klik poligon kecamatan untuk melihat desa/kelurahan; breadcrumb di panel dapat digunakan untuk kembali ke tingkat sebelumnya. Layer peta dimuat saat dibutuhkan dari GeoJSON terkompresi di `public/data`.

Peta juga menampilkan lokasi program kakao dari database: Way Kanan, Lampung Selatan, Lampung Barat, Mesuji, Tulang Bawang Barat, Lampung Timur, dan Lampung Tengah. Lokasi tambahan yang dimasukkan administrator di luar daftar layer tersebut dimuat otomatis sebagai **Lokasi tambahan**. Klik titik untuk melihat nama kelompok, kabupaten, desa, kecamatan, luas lahan, jumlah benih, varietas, HOK, dan koordinat. Data awal diimpor dari GeoJSON sumber; setelahnya database menjadi sumber data untuk peta dan perubahan dilakukan melalui halaman pengelolaan. NIK dan nomor telepon tidak disimpan.

Fitur analisis spasial menghitung jumlah titik kakao dan total luas lahan di dalam poligon kabupaten, kecamatan, atau desa yang diklik. Penghitungan menggunakan geometri batas GeoJSON dan mencakup semua program kakao yang dimuat.

Layer Lampung Selatan menampilkan 48 lokasi peremajaan dari tabel Tahun Anggaran 2026, dengan total luas 500 ha. Dua kelompok dengan koordinat yang sama ditampilkan bersama dalam satu popup. Tujuh titik yang koordinatnya ambigu atau tidak cocok dengan batas administrasi pada peta ditandai untuk diverifikasi.

Kabupaten Lampung Barat memiliki dua layer terpisah dari dokumen Tahun Anggaran 2026: 19 lokasi peremajaan dengan total 500 ha dan 25 lokasi perluasan dengan total 1.400 ha. Koordinat yang memiliki format ambigu ditandai untuk diverifikasi; satu lokasi peremajaan dengan bujur 140.25936 E tidak ditampilkan sebagai titik sampai koordinat sumber dikonfirmasi. Beberapa titik lain memakai normalisasi yang dicatat pada popup dan tetap perlu diverifikasi.

Layer perluasan kakao Mesuji dari dokumen CPCL Tahun Anggaran 2026 memuat 53 kelompok dengan total 1.200 ha, 1.200.000 benih, dan 15.600 HOK. Empat koordinat sumber yang tidak valid atau menyimpang tidak dipetakan dan ditandai untuk verifikasi. Dokumen CPCL Mesuji terbitan Juli 2026 memuat 10 kelompok seluas 200 ha tanpa koordinat, sehingga tidak dimasukkan sebagai titik peta.

Layer perluasan kakao Tulang Bawang Barat berasal dari lampiran CPCL Tahun Anggaran 2026. Ada 45 baris bernomor (nomor 10 tidak tercantum), dengan luas baris yang tersedia 837,635 ha; dokumen mencantumkan total 844,635 ha. Semua 45 lokasi ditampilkan di dalam poligon desa masing-masing. Untuk 23 entri yang koordinat dokumennya tidak sesuai dengan desa, peta memakai titik representatif di dalam poligon desa; koordinat sumber tetap disimpan dan entri ditandai untuk membedakan titik perkiraan dari lokasi kebun terukur. Luas lahan dan HOK disimpan hingga tiga angka desimal agar sesuai sumber.

Layer perluasan Lampung Tengah memuat 64 lokasi dengan total 500 ha. Sebanyak 39 titik yang koordinat dokumennya cocok dan berada di desa yang tercantum tidak ditandai untuk verifikasi; 25 titik representatif tetap ditandai karena koordinat sumbernya berada di luar batas desa.

Sebanyak 15 desa/kelurahan tanpa kode kecamatan pada shapefile tidak dimasukkan ke tampilan bertingkat karena hubungan induknya tidak dapat dipastikan.

## Deploy ke Render dengan Neon

Repository ini menyertakan `Dockerfile` untuk menjalankan Laravel di Render. Container akan menjalankan migrasi dan mengimpor lokasi awal dari GeoJSON saat mulai. File `.env` lokal tidak dimasukkan ke image.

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
5. Buat akun admin melalui shell deployment dengan `php artisan admin:create`, lalu masukkan nama, email, dan kata sandi ketika diminta.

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
