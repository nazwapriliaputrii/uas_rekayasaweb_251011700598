# KarirKampus - Portal Lowongan Kerja & Magang

Proyek UAS Rekayasa Web (Laravel 13), Universitas Pamulang.

- Nama: Nazwa Aprilia Putri
- NIM: 251011700598
- Digit terakhir NIM: 8
- Tema: **KarirKampus** (Portal Lowongan Kerja & Magang)

## Deskripsi
Aplikasi web yang mempertemukan perusahaan dan pelamar. Perusahaan memasang lowongan, pelamar mengunggah CV dan melamar, admin mengelola data bidang.

## Fitur
- Registrasi, login, logout (Laravel Breeze) dan pengalihan dashboard sesuai role
- Tiga role: admin, perusahaan, pelamar, dibatasi middleware `role` (akses tidak sah menghasilkan 403)
- CRUD Lowongan dan CRUD Bidang (pagination dan pencarian)
- Upload CV (PDF, maks. 2 MB) ke disk privat, hanya dapat diunduh pemilik dan admin
- Aturan bisnis lamaran (memakai `DB::transaction`): satu pelamar hanya sekali melamar per lowongan, lowongan otomatis tutup setelah batas waktu, perusahaan hanya melihat lamaran pada lowongannya sendiri
- RESTful API `/api/v1` dengan Sanctum, API Resource, dan format JSON `success`, `message`, `data`
- Dashboard yang memanggil API lewat `fetch` (ada indikator loading dan penanganan galat)
- Koleksi Postman di `docs/postman_collection.json` (9 request)

## Instalasi

    git clone <url-repo>
    cd uas_rekayasaweb_251011700598
    composer install
    copy .env.example .env
    php artisan key:generate

Buat database `uas_rekayasaweb`, atur `DB_*` di `.env`, lalu:

    php artisan migrate:fresh --seed
    npm install
    npm run build
    php artisan serve

## Akun Uji
Semua akun berpassword `password`.

| Role | Email |
|---|---|
| Admin | admin@karirkampus.test |
| Perusahaan | perusahaan1@karirkampus.test |
| Pelamar | pelamar1@karirkampus.test |

## ERD
Lihat `docs/erd.png`.

## Analisis Keamanan
| Ancaman | Penanganan | Letak kode |
|---|---|---|
| CSRF | Token `@csrf` pada semua form, middleware CSRF bawaan Laravel pada rute web | `resources/views/**` (setiap form POST) |
| XSS | Output Blade di-escape dengan `{{ }}`, data dari API ditampilkan lewat `textContent` | `resources/views/**`, `dashboard.blade.php` |
| SQL Injection | Query lewat Eloquent/Query Builder (parameter ter-bind), tanpa SQL mentah | `app/Http/Controllers/*`, `app/Http/Controllers/Api/V1/*` |
| Password | Di-hash lewat cast `hashed` | `app/Models/User.php` (`casts()`) |
| Mass assignment | Semua model memakai `$fillable` | `app/Models/*` |
| Brute force | Login web dibatasi `RateLimiter` Breeze (5 percobaan), login API memakai `throttle:5,1` | `app/Http/Requests/Auth/LoginRequest.php`, `routes/api.php` |
| Otorisasi | Middleware `role` dan pengecekan kepemilikan data | `app/Http/Middleware/RoleMiddleware.php`, `LowonganController::izin()` |
| Berkas sensitif | CV di disk privat, unduhan dibatasi pemilik dan admin | `PelamarController::simpanCv()` dan `unduh()` |

## Dokumentasi Debugging
| No | Gejala | Penyebab | Perbaikan |
|---|---|---|---|
| 1 | Halaman `/pelamar/dashboard` galat 500 `ParseError: unexpected identifier "datang"` | Saat mengganti teks di `dashboard.blade.php`, sisa kurung `{{ __() }}` bawaan Breeze tercampur dengan kode baru | Menulis ulang baris tersebut dengan `Selamat datang, {{ auth()->user()->name }}`, lalu `php artisan view:clear` |
| 2 | Halaman `/profile` galat `Cannot declare class PelamarController, because the name is already in use` | Kode PelamarController tidak sengaja tertempel di `ProfileController.php`. Pengecekan `Select-String -Pattern "^class "` memperlihatkan nama kelas tidak cocok dengan nama berkas | Mengembalikan `ProfileController.php` ke isi aslinya, lalu `php artisan optimize:clear` |
| 3 | Halaman `/cv` galat `Call to undefined method PelamarController::cv()` | `PelamarController.php` masih berisi kerangka kosong sehingga metode `cv()` tidak ada | Mengisi `PelamarController` (metode `cv`, `simpanCv`, `unduh`) dan `CvRequest` |

Pencegahan N+1: semua daftar lowongan memakai eager loading `with(['perusahaan','bidang'])` dan `withCount('lamaran')`.

## Pengujian

    php artisan test

Mencakup login, otorisasi role (403), CRUD, endpoint API (200/201/401/403/404/422), dan aturan bisnis lamaran.

## Deployment
Konfigurasi produksi: `APP_ENV=production`, `APP_DEBUG=false`, lalu `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan optimize`, dan `php artisan storage:link`.

Alamat aplikasi: (isi setelah deploy)