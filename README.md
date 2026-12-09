# WebGIS Dinamis Sebaran & Pemantauan Kakao Provinsi Lampung

Aplikasi Sistem Informasi Geografis (WebGIS) berbasis **Laravel + Leaflet + PostgreSQL/MySQL** untuk memetakan sebaran kelompok tani penerima program peremajaan dan perluasan kakao di Provinsi Lampung, lengkap dengan poligon blok kebun hasil digitasi QGIS serta pemantauan indeks vegetasi (**NDVI**) dan curah hujan (**CHIRPS**) runtun waktu 10 periode berurutan (`2026-01` s.d. `2026-10`).

- **Link Hosting:** *(isi dengan URL Render setelah deploy)*
- **Repository GitHub:** https://github.com/RDSaputraaa/Project_Akhir_Kakao

## Arsitektur Tech Stack

- **Development Workbench (QGIS):** Penyiapan batas administrasi, normalisasi koordinat, serta digitasi poligon sampel blok kebun kakao (`digitasi-blok-kakao.geojson`).
- **Spatial Database (PostgreSQL / MySQL):** Menyimpan data lokasi program kakao (`cocoa_locations`), data runtun waktu NDVI & CHIRPS (`kecamatan_climate_indices`), serta autentikasi admin (`users`).
- **Backend API Server (Laravel):** Menyediakan endpoint RESTful/GeoJSON dinamis (`/map-data/cocoa-locations`, `/map-data/climate-indices`) serta antarmuka CRUD Admin (`/admin/locations`, `/admin/climate-indices`).
- **Web Display (Leaflet Interactive Map):** Menampilkan peta dasar OpenStreetMap, 5 peta tematik (`P1`–`P5`), legenda dinamis, popup atribut, drill-down wilayah, dan analisis spasial di browser.

## Fitur Utama

1. **5 Peta Tematik (P1–P5) dengan Simbologi Sesuai Sifat Data & Legenda Dinamis:**
   - **P1 · Sebaran Program Kakao (Nominal/Kategori):** Membedakan titik lokasi program peremajaan & perluasan per kabupaten beserta poligon digitasi blok kebun.
   - **P2 · Indeks Vegetasi NDVI (Choropleth/Rasio):** Gradasi hijau berdasarkan nilai NDVI Sentinel-2 per kecamatan/kabupaten sesuai periode terpilih.
   - **P3 · Curah Hujan CHIRPS (Choropleth/Rasio):** Gradasi biru berdasarkan curah hujan bulanan (mm) per kecamatan/kabupaten sesuai periode terpilih (otomatis memilih periode CHIRPS terbaru yang tersedia, mis. `2026-09`).
   - **P4 · Luas Lahan Bantuan (Simbol Proporsional):** Ukuran titik menyesuaikan luas lahan bantuan (`ha`).
   - **P5 · Kepadatan & Status Verifikasi (Analisis Spasial):** Choropleth total luas bantuan per wilayah serta warna status verifikasi koordinat lapangan.
2. **Data Dinamis & Runtun Waktu (`2026-01` s.d. `2026-10`):**
   - Admin dapat menambah, mengubah, dan menghapus **lokasi kakao** (`/admin/locations`) maupun **data runtun waktu NDVI & CHIRPS** (`/admin/climate-indices`).
   - Penambahan periode baru (misalnya `2026-11`) melalui halaman admin langsung memperbarui pilihan periode dan tampilan peta `P2`/`P3` (tersedia tautan langsung **Lihat perubahan di peta** setelah simpan).
3. **Analisis Spasial:**
   - **Point-in-Polygon:** Menghitung jumlah titik kakao (terverifikasi & perlu verifikasi), total luas lahan (`ha`), dan ringkasan NDVI/CHIRPS di dalam batas kabupaten, kecamatan, atau desa yang diklik.
   - **Analisis Radius / Buffer & Jarak Terdekat:** Menggambar lingkaran radius (`5 km`, `10 km`, `25 km`, `50 km`) dari titik klik untuk menghitung jumlah poktan (peremajaan/perluasan), luas lahan, jumlah benih, sekaligus menampilkan garis & jarak ke titik kakao terdekat.
4. **Navigasi Wilayah Bertingkat:** Drill-down interaktif Provinsi → Kabupaten/Kota → Kecamatan → Desa/Kelurahan dengan pencarian dan breadcrumb.

## Sumber Data

1. **Batas Administrasi Indonesia (Kabupaten, Kecamatan, Desa):** [BIG / Inageoportal](https://tanahair.indonesia.go.id/)
2. **Data Lokasi Program Kakao (CPCL Tahun Anggaran 2026):** [Ditjen Perkebunan Kementerian Pertanian RI](https://ditjenbun.pertanian.go.id/) / Dinas Perkebunan
3. **Indeks Vegetasi (NDVI):** [Copernicus Sentinel-2 SR Harmonized](https://developers.google.com/earth-engine/datasets/catalog/COPERNICUS_S2_SR_HARMONIZED) via Google Earth Engine (`2026-01` s.d. `2026-10`)
4. **Curah Hujan Bulanan:** [UCSB CHIRPS Daily](https://developers.google.com/earth-engine/datasets/catalog/UCSB-CHG_CHIRPS_DAILY) via Google Earth Engine (`2026-01` s.d. `2026-09`)
5. **Data Digitasi Sendiri:** Poligon sampel blok kebun kakao hasil digitasi di QGIS (`public/data/digitasi-blok-kakao.geojson`, CRS WGS 84 / EPSG:4326)
6. **Peta Dasar:** [OpenStreetMap](https://www.openstreetmap.org/copyright)

## Struktur Folder Utama

```text
Project_Akhir_Kakao/
├── app/
│   ├── Console/Commands/        # Perintah CLI (admin:create)
│   ├── Http/Controllers/        # Endpoint GeoJSON/JSON peta & CRUD Admin
│   └── Models/                  # Model Eloquent (CocoaLocation, KecamatanClimateIndex, User)
├── database/
│   ├── data/                    # Dataset CSV NDVI & CHIRPS 2026
│   ├── migrations/              # Skema migrasi Laravel
│   ├── seeders/                 # Seeder idempoten (CocoaLocationSeeder, KecamatanClimateIndexSeeder)
│   └── sql/                     # File SQL skema (PostgreSQL & MySQL) + SQL data lengkap
├── docker/                      # Konfigurasi Apache & entrypoint deploy Docker/Render
├── public/data/                 # GeoJSON batas administrasi, titik kakao, dan poligon digitasi QGIS
├── resources/views/             # Tampilan peta Leaflet (map.blade.php) & halaman Admin
├── routes/web.php               # Definisi rute publik, API peta, dan admin
└── tests/Feature/               # Pengujian otomatis PHPUnit
```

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
3. **File SQL Skema & Data:** Tersedia juga file SQL siap pakai di folder `database/sql/`:
   - PostgreSQL (Neon/Render): [`database/sql/sig_kakao_schema.sql`](database/sql/sig_kakao_schema.sql)
   - MySQL/MariaDB (Laragon): [`database/sql/sig_kakao_mysql.sql`](database/sql/sig_kakao_mysql.sql)
   - Data awal (314 lokasi kakao + 2.290 baris runtun waktu): [`database/sql/sig_kakao_data.sql`](database/sql/sig_kakao_data.sql)

## Screenshot

> *(Tambahkan screenshot halaman utama peta P1–P5, analisis radius/jarak terdekat, dan halaman admin di sini sebelum pengumpulan final)*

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

Halaman pengelolaan menyediakan tambah, ubah, hapus, pencarian, dan filter program/kabupaten. Setiap lokasi menyimpan nama kelompok, program, tahun anggaran, wilayah, luas, jumlah benih, varietas, HOK, koordinat, sumber, dan catatan verifikasi. Pada formulir tambah/ubah, kabupaten/kota, kecamatan, dan desa/kelurahan dipilih berjenjang; peta menyorot batas wilayah yang dipilih. Klik peta atau geser marker untuk mengisi koordinat, atau masukkan latitude dan longitude secara manual. Keduanya harus diisi berpasangan dan berada dalam rentang yang valid. Tanpa koordinat, lokasi tetap tersimpan tetapi tidak ditampilkan sebagai titik peta.

## Peta Administrasi

Di halaman utama, klik poligon kabupaten/kota untuk melihat kecamatannya. Klik poligon kecamatan untuk melihat desa/kelurahan; breadcrumb di panel dapat digunakan untuk kembali ke tingkat sebelumnya. Layer peta dimuat saat dibutuhkan dari GeoJSON terkompresi di `public/data`.

Peta juga menampilkan lokasi program kakao dari database: Way Kanan, Lampung Selatan, Lampung Barat, Mesuji, Tulang Bawang Barat, Lampung Timur, dan Lampung Tengah. Lokasi tambahan yang dimasukkan administrator di luar daftar layer tersebut dimuat otomatis sebagai **Lokasi tambahan**. Klik titik untuk melihat nama kelompok, kabupaten, desa, kecamatan, luas lahan, jumlah benih, varietas, HOK, dan koordinat. Untuk titik yang sumber koordinatnya tidak cocok dengan desa, peta memakai titik representatif di dalam batas desa, bukan lokasi kebun terukur; koordinat dari dokumen tetap disimpan dan titik diberi status perlu verifikasi. Status ini berarti posisi kebun perlu dikonfirmasi di lapangan, bukan berarti titik tidak muncul di peta. Data awal diimpor dari GeoJSON sumber; setelahnya database menjadi sumber data untuk peta dan perubahan dilakukan melalui halaman pengelolaan. NIK dan nomor telepon tidak disimpan.

Fitur analisis spasial menghitung jumlah titik kakao dan total luas lahan di dalam poligon kabupaten, kecamatan, atau desa yang diklik. Penghitungan menggunakan geometri batas GeoJSON dan mencakup semua program kakao yang dimuat.

Layer Way Kanan menampilkan 18 lokasi perluasan seluas 250 ha; satu titik representatif di Desa Baratyudha ditandai untuk verifikasi. Layer peremajaan Lampung Timur menampilkan 42 lokasi seluas 500 ha dan ditandai untuk verifikasi koordinat.

Layer Lampung Selatan menampilkan 48 lokasi peremajaan dari tabel Tahun Anggaran 2026, dengan total luas 500 ha. Tujuh titik yang koordinat sumbernya ambigu atau disesuaikan agar berada di desa yang tercantum ditandai untuk diverifikasi.

Kabupaten Lampung Barat memiliki dua layer terpisah dari dokumen Tahun Anggaran 2026: 19 lokasi peremajaan dengan total 500 ha dan 25 lokasi perluasan dengan total 1.400 ha. Semua lokasi ditampilkan di dalam desa yang tercantum. Tiga titik peremajaan dan empat titik perluasan yang koordinatnya ambigu atau memakai titik representatif ditandai untuk diverifikasi.

Layer perluasan kakao Mesuji dari dokumen CPCL Tahun Anggaran 2026 memuat 53 kelompok dengan total 1.200 ha, 1.200.000 benih, dan 15.600 HOK. Semua lokasi ditampilkan di dalam desa yang tercantum; empat titik representatif ditandai untuk diverifikasi. Dokumen CPCL Mesuji terbitan Juli 2026 memuat 10 kelompok seluas 200 ha tanpa koordinat, sehingga tidak dimasukkan sebagai titik peta.

Layer perluasan kakao Tulang Bawang Barat berasal dari lampiran CPCL Tahun Anggaran 2026. Ada 45 baris bernomor (nomor 10 tidak tercantum), dengan luas baris yang tersedia 837,635 ha; dokumen mencantumkan total 844,635 ha. Semua 45 lokasi ditampilkan di dalam poligon desa masing-masing. Untuk 23 entri yang koordinat dokumennya tidak sesuai dengan desa, peta memakai titik representatif di dalam poligon desa; koordinat sumber tetap disimpan dan entri ditandai untuk membedakan titik perkiraan dari lokasi kebun terukur. Luas lahan dan HOK disimpan hingga tiga angka desimal agar sesuai sumber.

Layer perluasan Lampung Tengah memuat 64 lokasi dengan total 500 ha. Sebanyak 39 titik berada di desa yang tercantum tanpa penyesuaian; 25 titik representatif ditandai untuk verifikasi karena koordinat sumbernya berada di luar batas desa.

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
