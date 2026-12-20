# Catatan Integrasi Open Library Search API

## 1. Informasi Endpoint & Parameter
* **Base URL:** `https://openlibrary.org`
* **Method:** `GET`
* **Parameter yang Digunakan:**
  * `q`: Kata kunci pencarian buku (contoh: `laravel`).
  * `limit`: Batas jumlah data buku yang diambil per permintaan (contoh: `5`).
  * *(Parameter lain dari dokumentasi resmi: `page`, `offset`, `fields`, `sort`, `lang`).*

## 2. Batas Laju (Rate Limit) & Kebijakan Akses
Berdasarkan dokumentasi resmi Open Library Developer Center:
* **Tanpa identitas:** Maksimal **1 request per detik**.
* **Teridentifikasi (dengan header `User-Agent` berisi nama aplikasi & kontak):** Maksimal **3 request per detik**.
* Pelanggaran batas laju dapat menyebabkan pembatasan akses atau pemblokiran IP.

## 3. Struktur Respons JSON
* Daftar hasil pencarian berada di dalam array **`docs`**.
* Metadata tambahan di level atas: `numFound` (total temuan), `start` (indeks awal), dan `q` (query pencarian).

## 4. Pemetaan Field ke Tabel `books`

| Kolom Tabel `books` | Field Open Library (`docs[]`) | Tipe Data Asli | Keterangan & Penanganan |
| :--- | :--- | :--- | :--- |
| `external_id` | `key` | `string` (contoh: `"/works/OL30423135W"`) | ID unik karya (*work key*) dari Open Library. |
| `title` | `title` | `string` | Judul buku utama. |
| `author_name` | `author_name` | `array of strings` (opsional) | Berupa daftar array; digabung menjadi teks (`implode`) atau `null` jika tidak ada (contoh kasus pada *Laravel Secrets* yang tidak memiliki key `author_name`). |
| `first_publish_year` | `first_publish_year` | `integer` (opsional) | Tahun terbit pertama; bernilai `null` jika kosong. |
