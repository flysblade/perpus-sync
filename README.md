# Pustaka: Sinkronisasi Katalog Buku (Laravel + Open Library API)

Tugas T3 MKU221505 (Integrasi API Eksternal dan Sinkronisasi Data CRUD).
Nama: Dfliyatul Masruroh | NIM: 2421500017

Aplikasi Laravel yang punya CRUD lokal untuk tabel `books` dan menyinkronkan data dari
[Open Library Search API](https://openlibrary.org/search.json?q=laravel). Setiap proses
sinkronisasi dicatat di tabel `sync_logs`.

## Fitur
- CRUD RESTful untuk buku (`/api/books`) dengan validasi input.
- Sinkronisasi dari Open Library lewat Job di background (queue).
- Kunci anti-duplikat: `external_id` (dari `work_key` Open Library).
- Aturan konflik last-write-wins berbasis `synced_at`.
- Penanganan timeout, HTTP 429, dan error 5xx dengan retry dan backoff.
- Pencatatan hasil sinkronisasi dan error ke `sync_logs`.
- Pembatasan frekuensi pada endpoint sinkronisasi (`throttle`).

## Kebutuhan
- PHP 8.3 (versi yang dipakai saat pengembangan), Composer
- MySQL / MariaDB
- Git, Postman (opsional, buat uji endpoint)

## Instalasi
```bash
git clone [https://github.com/flysblade/perpus-sync.git]
cd perpus-sync
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```
DB_CONNECTION=mysql
DB_DATABASE=pustaka_sync
DB_USERNAME=root
DB_PASSWORD=
QUEUE_CONNECTION=database
OPENLIBRARY_CONTACT=[email aktif kamu]
```

`OPENLIBRARY_CONTACT` dikirim lewat header User-Agent sesuai anjuran dokumentasi Open Library.

Lalu:
```bash
php artisan migrate
```

## Menjalankan
Butuh dua terminal:
```bash
php artisan serve
php artisan queue:work
```

## Endpoint
| Metode | Alamat | Keterangan |
|---|---|---|
| GET | `/api/books` | Daftar buku (paginasi) |
| GET | `/api/books/{id}` | Detail satu buku |
| POST | `/api/books` | Tambah buku |
| PUT | `/api/books/{id}` | Ubah buku |
| DELETE | `/api/books/{id}` | Hapus buku |
| POST | `/api/sync` | Mulai sinkronisasi (body: `q`, opsional `limit` 1-50). Balasan 202, maksimal 5 request per menit |
| GET | `/api/sync-logs` | Riwayat sinkronisasi (paginasi) |

Tambahkan header `Accept: application/json` di setiap request.

Contoh body `POST /api/sync`:
```json
{ "q": "laravel", "limit": 5 }
```

## Bukti pengujian
Koleksi Postman ada di folder `postman/`. Tangkapan layar dan analisis ada di laporan PDF.

## Catatan
- Endpoint belum memakai autentikasi (dicatat sebagai keterbatasan di laporan).
- Penggunaan AI generatif dideklarasikan di laporan.