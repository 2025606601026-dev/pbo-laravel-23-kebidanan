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

| Materi | Implementasi pada proyek |
| --- | --- |
| 1. Pengenalan PBO dan Laravel | Struktur Laravel 12, konfigurasi, migration, route, dan aplikasi BidanCare. |
| 2. Class dan object | Class domain `MaternalService`, `AntenatalCare`, `ImmunizationService`, `MotherService`, `CareRecordService`, dan `HealthRecordService`; object domain dibuat di controller/service. |
| 3. Property dan method | Property `$mother`, method `mother()`, `setMother()`, `recommendedFollowUp()`, dan method proses pada service di `app/Domain` serta `app/Services`. |
| 4. Constructor | `__construct(Mother $mother)` pada `app/Domain/MaternalService.php` menginisialisasi state ibu; constructor injection juga digunakan controller. |
| 5. Encapsulation | Property `protected` pada `MaternalService`, property `private` pada `HealthRecordService`, serta getter/setter untuk state ibu. |
| 6. Inheritance | `AntenatalCare` dan `ImmunizationService` menggunakan `extends MaternalService`. |
| 7. Polymorphism | Kedua child class meng-override `recommendedFollowUp()` dengan perilaku berbeda. |
| 8. Abstraction | `MaternalService` adalah abstract class dan tidak dapat dibuat langsung. |
| 9. Interface | `HealthRecordInterface` menjadi kontrak `createRecord()` dan diimplementasikan `HealthRecordService`. |
| 10. Static dan Trait | `HealthRecordService::activeMotherLabel()` adalah static; `FormatsHealthMetrics` digunakan untuk format berat badan. |
| 11. Exception handling | `HealthRecordService` dan `CareRecordService` memakai `try-catch` dan melempar `MaternalCareException`. |
| 12. Relasi object dan database | `Mother` memiliki relasi ke kunjungan, imunisasi, janji, dan catatan kesehatan; foreign key dibuat di migration pelayanan. |
| 13. MVC dan Service Layer | Routing di `routes/web.php`, Controller di `app/Http/Controllers`, logika di `app/Services`, model di `app/Models`, dan Blade di `resources/views`. |
| 14. Testing dan publikasi | Tes feature/unit ada di `tests/Feature/MaternalCareWorkflowTest.php` dan `tests/Unit/MaternalServiceTest.php`; riwayat commit lokal tersedia. Tautan GitHub/video dan screenshot ditambahkan setelah publikasi. |

## Pengujian

Jalankan seluruh tes otomatis dengan:

```bash
php artisan test
```

Tes mencakup login, CRUD ibu, relasi pemeriksaan, role admin/user, penyaringan laporan, inheritance/polymorphism, setter, trait, dan static method.

## Database

Tabel inti: `users`, `mothers`, `antenatal_visits`, `immunization_services`, `appointments`, dan `health_records`, ditambah tabel bawaan Laravel. Data pelayanan terhubung ke ibu dan tenaga kesehatan melalui foreign key.

## Identitas dan publikasi

- Mahasiswa: Cici Fitri Anggraini
- Nomor tema: 23 — Sistem Pelayanan Kebidanan
- NPM: 2025606601026
- Kelas: 3 STI A 
- Repository: `pbo-laravel-23-kebidanan`
- Screenshot aplikasi:
![Dashboard BidanCare](docs/screenshots/dashboard.png)
![Profil Ibu](docs/screenshots/profil-ibu.png)
![Laporan](docs/screenshots/laporan.png)
- GitHub: https://github.com/2025606601026-dev/pbo-laravel-23-kebidanan
- Video demo 15–20 menit: [Tonton di YouTube](https://youtu.be/IAEucq16rcE)