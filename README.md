# Lab10Web: REST API dan Fetch (Praktikum 12)

Lanjutan Praktikum 10 (OOP, modular) dan 11 (login, session). Ditambah REST API artikel dalam JSON dan halaman yang memakai Fetch tanpa reload.

## Cara menjalankan
1. Ekstrak `lab10_php_oop` ke `htdocs` (XAMPP) atau `www` (Laragon), lalu jalankan Apache dan MySQL.
2. Database baru: impor `database.sql`. Jika tabel `users` lama sudah ada, jalankan `migrasi_praktikum12.sql` dulu, lalu `database.sql`.
3. Sesuaikan `config.php` bila perlu.
4. Buka `http://localhost/lab10_php_oop/artikel/api-demo`.
5. Daftar akun, lalu login. Untuk menjadikannya admin (bisa menghapus), jalankan lalu login ulang:
```sql
UPDATE users SET role = 'admin' WHERE email = 'email-kamu@contoh.com';
```
Butuh PHP 8.0 ke atas. Jika nama folder diubah, ubah juga `RewriteBase` di `.htaccess`.

## Struktur yang ditambahkan
```
api/artikel.php              # endpoint JSON
assets/js/artikel-api.js     # Fetch: tampil, tambah, ubah, hapus
class/Auth.php               # login dan session
module/auth/                 # login (juga registrasi), logout
module/artikel/api-demo.php  # halaman demo
```

## Endpoint
URL: `/lab10_php_oop/api/artikel.php`

| Method | URL | Akses | Sukses |
|---|---|---|---|
| GET | `artikel.php` | publik | 200 |
| POST | `artikel.php` | login | 201 |
| PUT | `artikel.php?id=1` | login | 200 |
| DELETE | `artikel.php?id=1` | admin | 200 |

Request tulis memakai header `Content-Type: application/json` dan `X-CSRF-Token` (diambil halaman demo dari session).

Request POST/PUT:
```json
{ "judul": "Belajar API", "isi": "Contoh isi artikel" }
```
Response:
```json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 1 }
```
Response GET:
```json
{ "success": true, "data": [ { "id": 1, "judul": "Belajar API", "isi": "Contoh isi artikel" } ] }
```
Status gagal: 400 input/ID tidak valid, 401 belum login, 403 token salah atau bukan admin, 404 tidak ditemukan, 405 method tidak didukung, 500 kesalahan server.

## Pengujian
| Skenario | Harapan |
|---|---|
| GET saat tabel kosong | `data: []` |
| POST tanpa login | 401, JSON |
| POST judul kosong | 400 |
| POST valid setelah login | 201, data ada di phpMyAdmin |
| `fetch(url, {method:'PATCH'})` | 405 |
| MySQL dimatikan | 500 |
| Judul `<script>alert(1)</script>` | tampil sebagai teks |
| DevTools: Network offline | pesan gagal di halaman |

Uji POST tanpa login dari Console:
```js
fetch('/lab10_php_oop/api/artikel.php', {method: 'POST'}).then(r => r.json()).then(console.log)
```
Uji juga CRUD barang (kini wajib login), login, dan logout.

## Kendala dan debugging
Periksa status dan response di tab Network, error JavaScript di Console, dan log Apache/PHP. Tulis di sini kendala yang benar-benar kamu alami.

## Screenshot
JSON endpoint, Network tab (GET/POST), uji tanpa login, input tidak valid, dan data di database.

## Praktikum 13: pagination, pencarian, dan pengujian
- Halaman: `/lab10_php_oop/artikel/index`
- Endpoint: `GET api/artikel-list.php?q=&page=1&per_page=10&sort=baru` (publik; `per_page` 5, 10, atau 20; `sort` baru atau lama)
- Response: `{ "success": true, "data": [], "pagination": { "current_page": 1, "per_page": 10, "total": 0, "total_pages": 1 } }`
- `LIMIT/OFFSET` mengambil satu potongan data, `offset = (page - 1) * per_page`. Fetch memperbarui daftar tanpa reload. Debounce menunggu 350 ms setelah ketikan terakhir.
- Data uji: impor `data_uji.sql` (25 artikel, sekali saja).
- Lembar pengujian: `LAPORAN_PENGUJIAN.md`.
