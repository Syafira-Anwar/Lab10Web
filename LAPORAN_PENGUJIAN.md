# Laporan Pengujian Lab10Web (Praktikum 13)

Lingkungan: OS ___ , browser dan versi ___ , PHP ___ , MySQL ___ , localhost.

## Test case
| ID | Langkah | Hasil diharapkan | Hasil aktual | PASS/FAIL | Bukti |
|---|---|---|---|---|---|
| TC-01 | Login dengan akun benar | Masuk ke halaman artikel | | | |
| TC-02 | Login password salah | Ditolak dengan pesan umum | | | |
| TC-03 | Buka `barang/index` tanpa login | Diarahkan ke login | | | |
| TC-04 | Logout lalu tekan Back | Halaman terlindungi tidak tampil | | | |
| TC-05 | Kirim form kosong | Data tidak tersimpan | | | |
| TC-06 | Tambah barang | Muncul di daftar | | | |
| TC-07 | Ubah barang | Perubahan tersimpan | | | |
| TC-08 | Hapus barang uji | Ada konfirmasi, data hilang | | | |
| TC-09 | GET `api/artikel.php` | 200, JSON | | | |
| TC-10 | PUT `api/artikel.php?id=99999` (login, token benar) | 404, tanpa detail internal | | | |
| AJ-01 | Buka `artikel/index` | Maksimal 10 data | | | |
| AJ-02 | Klik Berikutnya | Halaman 2 tanpa reload | | | |
| AJ-03 | Klik Sebelumnya | Kembali ke halaman 1 | | | |
| AJ-04 | Cari kata yang ada | Hanya yang cocok | | | |
| AJ-05 | Cari kata acak | "Data tidak ditemukan." | | | |
| AJ-06 | Cari saat di halaman akhir | Mulai dari halaman 1 | | | |
| AJ-07 | Kosongkan pencarian | Semua data kembali | | | |
| AJ-08 | Matikan MySQL lalu cari | Pesan gagal tampil | | | |
| AJ-09 | Cari `%` atau `_` | Dianggap karakter biasa | | | |
| AJ-10 | `artikel-list.php?page=999&per_page=1000` | Halaman terakhir, 10 data per halaman | | | |
| AJ-11 | Judul `<b>tes</b>` | Tampil sebagai teks | | | |

## Temuan (dari peninjauan kode, buktikan saat menguji)
| No | Temuan | Dampak | Prioritas | Tindakan |
|---|---|---|---|---|
| 1 | Halaman terlindungi tidak mengirim `Cache-Control: no-store` secara eksplisit | Isi bisa terlihat lewat Back | Sedang | Diperbaiki di `index.php`; uji TC-04 |
| 2 | `api/artikel.php` GET mengirim seluruh artikel | Respons membesar seiring data | Sedang | Ditambah `artikel-list.php` berpaginasi |
| 3 | Login tidak membatasi percobaan | Rawan tebak password | Tinggi | Rekomendasi |
| 4 | `users_test.php` bisa diakses publik dan menulis database | Perubahan data tanpa login | Tinggi | Hapus sebelum dipublikasikan |

## Performa (sebelum: `api/artikel.php`, sesudah: `api/artikel-list.php`)
Jalankan `data_uji.sql`, lalu ukur di tab Network dengan cache dimatikan.

| Indikator | Sebelum | Sesudah |
|---|---|---|
| Ukuran transfer | | |
| Durasi request | | |

| Lighthouse dan Network | Halaman login | Daftar artikel |
|---|---|---|
| Jumlah request | | |
| Transferred size | | |
| Resource terbesar | | |
| Request paling lambat | | |
| Skor Performance | | |

## Usability
Tugas: U-01 login, U-02 cari menu daftar, U-03 tambah data, U-04 ubah data, U-05 logout.

| Responden | Tugas | Berhasil | Waktu (detik) | Komentar |
|---|---|---|---|---|
| R1 | | | | |
| R2 | | | | |
| R3 | | | | |

Kuesioner (1-5): navigasi, label, formulir, kemandirian, konsistensi, kenyamanan.

| Responden | P1 | P2 | P3 | P4 | P5 | P6 |
|---|---|---|---|---|---|---|
| R1 | | | | | | |
| R2 | | | | | | |
| R3 | | | | | | |

## Kesimpulan
(Isi berdasarkan hasil di atas.)
