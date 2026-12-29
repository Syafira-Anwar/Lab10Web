# Lab10Web (Praktikum 10 sampai 13)

Aplikasi PHP modular: CRUD barang, login dan hak akses, REST API artikel, serta pencarian dan pagination AJAX.

## Cara menjalankan
1. Ekstrak `lab10_php_oop` ke `C:\xampp\htdocs\`, lalu jalankan Apache dan MySQL.
2. Buka `http://localhost/lab10_php_oop/perbaiki.php`. Skrip ini membuat atau melengkapi database. Hapus file itu setelah selesai.
3. Buka `http://localhost/lab10_php_oop/auth/register`, daftar, lalu login.
4. Untuk menjadi admin, jalankan lalu login ulang:
```sql
UPDATE users SET role = 'admin' WHERE email = 'email-kamu@contoh.com';
```
Alternatif langkah 2 untuk database baru: impor `database.sql`.

## Isi per praktikum
| Praktikum | Isi |
|---|---|
| 10 | class `Form` dan `Database`, router, template, CRUD barang, `mobil.php`, `mahasiswa.php`, `form_input.php`, `users_test.php` |
| 11 | `class/Auth.php`, `module/auth/`, `module/dashboard/`, `module/admin/` |
| 12 | `api/artikel.php`, `assets/js/artikel-api.js` |
| 13 | `api/artikel-list.php`, `assets/js/artikel-list.js`, `data_uji.sql`, `LAPORAN_PENGUJIAN.md` |

## Skema users
`id`, `nama`, `email` (unik), `password_hash` (VARCHAR 255), `role` (default `user`).

## Daftar route
| Route | Akses |
|---|---|
| `auth/register`, `auth/login` | publik |
| `auth/logout` | POST |
| `artikel/index`, `artikel/api-demo` | publik (menulis lewat API wajib login) |
| `barang/index`, `barang/tambah`, `barang/ubah`, `barang/hapus` | login |
| `dashboard/index`, `dashboard/profil` | login |
| `admin/kelola` | admin |

## API
| Method | URL | Akses |
|---|---|---|
| GET | `api/artikel.php` | publik |
| POST | `api/artikel.php` | login dan token CSRF |
| PUT | `api/artikel.php?id=1` | login dan token CSRF |
| DELETE | `api/artikel.php?id=1` | admin dan token CSRF |
| GET | `api/artikel-list.php?q=&page=1&per_page=10&sort=baru` | publik |

Body POST/PUT: `{"judul":"...","isi":"..."}`. Status: 200, 201, 400, 401, 403, 404, 405, 500.

## Kendala dan solusi
| Kendala | Solusi |
|---|---|
| `Unknown column 'password'` / kolom users tidak ada | Tabel lama tidak berubah oleh `CREATE TABLE IF NOT EXISTS`; lengkapi dengan `perbaiki.php` |
| URL tanpa `index.php` tidak terbaca | Aktifkan `mod_rewrite`, cek `RewriteBase` |

## Catatan keamanan
Password di-hash, query memakai prepared statement, session diregenerasi setelah login. Sebelum dipublikasikan, hapus `perbaiki.php` dan `users_test.php`.
