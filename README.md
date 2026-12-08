# BidanCare — Sistem Pelayanan Kebidanan

Aplikasi web untuk mengelola data ibu, pemeriksaan kehamilan, imunisasi, janji kunjungan, dan catatan pelayanan. Proyek tugas besar Praktikum PBO × Laravel — Cici Fitri Anggraini, nomor 23.

## Teknologi

- PHP 8.2+
- Laravel 12
- MySQL (XAMPP)
- Blade, CSS, Eloquent ORM

## Fitur

- Login dan logout dengan role admin dan user. Admin memiliki hak hapus; user mengelola data tanpa menghapus.
- Dashboard statistik, catatan terbaru, dan jadwal yang akan datang.
- CRUD data ibu, pemeriksaan kehamilan, imunisasi, janji kunjungan, dan catatan kesehatan.
- Pencarian nama ibu, laporan rentang tanggal, dan pengingat tindak lanjut berdasarkan tanggal kontrol yang dicatat bidan.
- Profil ibu dengan riwayat pemeriksaan, imunisasi, dan catatan kesehatan.
- Validasi formulir dan relasi data Eloquent.

## Menjalankan aplikasi

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Jalankan MySQL dari XAMPP, buat database bernama `bidancare`, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`. Setelah itu jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Akun demo

- Admin: `admin@bidancare.test` / `BidanCare123!`
- User: `bidan@bidancare.test` / `BidanCare123!`

Ganti kata sandi demo sebelum aplikasi dipakai di luar lingkungan tugas.

## Pemetaan konsep PBO

| Materi | Implementasi |
| --- | --- |
| Class, object, property, method | `app/Domain/MaternalService.php`, `AntenatalCare.php`, `ImmunizationService.php` |
| Constructor, encapsulation | `MaternalService` dan `HealthRecordService` |
| Inheritance, polymorphism, abstraction | `MaternalService` → `AntenatalCare`, `ImmunizationService`; `recommendedFollowUp()` dioverride |
| Interface | `app/Interfaces/HealthRecordInterface.php` |
| Trait | `app/Traits/FormatsHealthMetrics.php` |
| Static | `HealthRecordService::activeMotherLabel()` |
| Exception handling | `app/Exceptions/MaternalCareException.php`, `HealthRecordService` |
| Relasi objek dan database | `app/Models/Mother.php` dan model terkait; migration pelayanan |
| MVC dan service layer | `app/Http/Controllers`, `app/Services`, `resources/views`, `routes/web.php` |

## Database

Tabel inti: `users`, `mothers`, `antenatal_visits`, `immunization_services`, `appointments`, dan `health_records`, ditambah tabel bawaan Laravel. Data pelayanan terhubung ke ibu dan tenaga kesehatan melalui foreign key.

## Identitas dan publikasi

- Mahasiswa: Cici Fitri Anggraini
- Nomor tema: 23 — Sistem Pelayanan Kebidanan
- NPM: lengkapi
- Kelas: lengkapi
- Repository: `pbo-laravel-23-kebidanan`
- Screenshot aplikasi dan tautan video demo 15–20 menit: tambahkan setelah perekaman dan publikasi.
