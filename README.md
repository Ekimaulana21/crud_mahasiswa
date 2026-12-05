# CRUD Mahasiswa (Laravel 13)

## Cara menjalankan
1. `composer install`
2. `cp .env.example .env` (di Windows: `copy .env.example .env`)
3. `php artisan key:generate`
4. Buat database `db_mahasiswa` di phpMyAdmin, lalu sesuaikan `.env`
5. `php artisan migrate`
6. `php artisan serve`
