# Katalog Menu Mie Satirr

## Deskripsi Proyek

Katalog Menu Mie Satirr adalah aplikasi web untuk menampilkan katalog menu kedai Mie Satirr secara digital. Pelanggan dapat melihat daftar menu, harga, status ketersediaan, serta tautan pemesanan ke GoFood, GrabFood, dan ShopeeFood tanpa perlu membuat akun.

Aplikasi ini dibuat untuk menggantikan katalog menu berbentuk gambar atau daftar cetak yang cepat usang. Admin dapat memperbarui menu, harga, dan status ketersediaan langsung dari dashboard. Selain itu tersedia asisten chat yang menjawab pertanyaan pelanggan tentang menu berdasarkan data yang tersimpan di basis data.

Proyek ini disusun untuk tugas UAS mata kuliah Rekayasa Perangkat Lunak semester 3 dan dijalankan secara lokal, tanpa deploy publik.

## Fitur

### Untuk Pelanggan

- Melihat seluruh menu dalam bentuk kartu berisi foto, nama, badge, tag, deskripsi, dan harga dalam Rupiah.
- Melihat status ketersediaan menu, Tersedia atau Habis.
- Memfilter menu berdasarkan kategori Mie, Dimsum, dan Minuman.
- Mencari menu berdasarkan nama.
- Mengatur jumlah kolom tampilan katalog.
- Memperbesar foto menu dengan fitur zoom.
- Membuka tautan pemesanan ke GoFood, GrabFood, atau ShopeeFood.
- Bertanya kepada asisten chat tentang menu, harga, kategori, dan rekomendasi sesuai anggaran.
- Mendapat jawaban cadangan dari data menu bila layanan AI sedang tidak tersedia.

### Untuk Admin

- Login memakai ID admin dan kata sandi dengan sesi server-side.
- Melihat seluruh menu pada dashboard.
- Menambah menu baru, termasuk unggah gambar atau tautan gambar.
- Mengubah data menu yang sudah ada.
- Menghapus menu.
- Melihat riwayat percakapan chatbot beserta sumber jawaban, AI atau fallback.

## Teknologi

| Komponen | Keterangan |
| :--- | :--- |
| Bahasa | PHP 8.2 atau lebih baru |
| Framework | Laravel 12 |
| Basis data | SQLite pada `database/database.sqlite` |
| Tampilan | Blade, Tailwind CSS CDN, Alpine.js CDN |
| Font | Plus Jakarta Sans |
| Layanan AI | Ollama lokal dengan model Qwen |
| Pengujian | PHPUnit melalui `php artisan test` |

Aset antarmuka dimuat lewat CDN, sehingga tidak ada proses build Node atau Vite yang perlu dijalankan.

## Struktur Folder

| Path | Isi |
| :--- | :--- |
| `app/Http/Controllers` | Controller untuk katalog, autentikasi admin, CRUD menu, dan chat |
| `app/Http/Middleware/AdminMiddleware.php` | Pemeriksaan sesi admin |
| `app/Models` | Model `Menu`, `Admin`, dan `ChatLog` |
| `app/Services/ChatbotService.php` | Filter pesan, pemanggilan Ollama, jawaban cadangan, pencatatan log |
| `routes/web.php` | Sepuluh route aplikasi |
| `resources/views` | Halaman katalog publik dan halaman admin |
| `database/migrations` | Tabel `menus`, `admins`, dan `chat_logs` |
| `database/seeders` | Data demo admin dan menu |
| `config/services.php` | Konfigurasi layanan Ollama |
| `tests/Feature` | Test fitur katalog, chatbot, dan autentikasi |

## Prasyarat

| Kebutuhan | Windows | Linux |
| :--- | :--- | :--- |
| PHP | 8.2 atau lebih baru | 8.2 atau lebih baru |
| Ekstensi PHP | pdo_sqlite, sqlite3, mbstring, openssl, curl, fileinfo | pdo_sqlite, sqlite3, mbstring, openssl, curl, fileinfo |
| Composer | Composer untuk Windows | Composer lewat apt atau installer resmi |
| Git | Git for Windows | paket `git` |
| Basis data | SQLite, sudah termasuk di PHP | paket `php-sqlite3` |

## Setup di Windows

Jalankan langkah berikut di PowerShell dari folder tempat kamu menyimpan proyek.

1. Pasang PHP 8.2 atau lebih baru. Salah satu cara termudah adalah memasang Laragon, lalu memilih versi PHP 8.2 atau lebih baru. Pastikan folder PHP masuk ke `PATH`, sehingga perintah `php -v` bekerja di PowerShell.
2. Aktifkan ekstensi PHP. Buka `php.ini` pada folder instalasi PHP, lalu pastikan baris berikut tidak diawali tanda titik koma:
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   extension=mbstring
   extension=openssl
   extension=curl
   extension=fileinfo
   ```
3. Pasang Composer melalui Composer-Setup.exe dari situs resmi Composer, lalu pastikan `composer -V` bekerja.
4. Pasang Git for Windows, lalu pastikan `git --version` bekerja.
5. Clone repositori dan masuk ke foldernya:
   ```powershell
   git clone <URL_REPOSITORI>
   cd katalog-menu
   ```
6. Salin berkas environment:
   ```powershell
   Copy-Item .env.example .env
   ```
7. Buat berkas basis data SQLite kosong:
   ```powershell
   New-Item database/database.sqlite -ItemType File
   ```
8. Buat application key:
   ```powershell
   php artisan key:generate
   ```
9. Jalankan migration:
   ```powershell
   php artisan migrate
   ```
10. Isi data demo. Seeder harus dijalankan manual karena `DatabaseSeeder` bawaan tidak memanggilnya:
    ```powershell
    php artisan db:seed --class=AdminSeeder
    php artisan db:seed --class=MenuSeeder
    ```
11. Buat tautan penyimpanan publik agar gambar unggahan dapat ditampilkan:
    ```powershell
    php artisan storage:link
    ```
12. Jalankan aplikasi:
    ```powershell
    php artisan serve
    ```

## Setup di Linux

Perintah berikut memakai Ubuntu atau Debian. Sesuaikan nama paket bila memakai distro lain.

1. Perbarui daftar paket dan pasang kebutuhan PHP, Composer, dan Git:
   ```bash
   sudo apt update
   sudo apt install php-cli php-sqlite3 php-mbstring php-xml php-curl unzip git composer
   ```
2. Pastikan versi PHP memenuhi syarat:
   ```bash
   php -v
   ```
3. Clone repositori dan masuk ke foldernya:
   ```bash
   git clone <URL_REPOSITORI>
   cd katalog-menu
   ```
4. Salin berkas environment:
   ```bash
   cp .env.example .env
   ```
5. Buat berkas basis data SQLite kosong:
   ```bash
   touch database/database.sqlite
   ```
6. Buat application key:
   ```bash
   php artisan key:generate
   ```
7. Jalankan migration:
   ```bash
   php artisan migrate
   ```
8. Isi data demo:
   ```bash
   php artisan db:seed --class=AdminSeeder
   php artisan db:seed --class=MenuSeeder
   ```
9. Buat tautan penyimpanan publik:
   ```bash
   php artisan storage:link
   ```
10. Jalankan aplikasi:
    ```bash
    php artisan serve
    ```
11. Buka `http://127.0.0.1:8000` di peramban.

## Menjalankan Aplikasi

Setelah `php artisan serve` berjalan, buka alamat berikut:

| Halaman | Alamat |
| :--- | :--- |
| Katalog publik | `http://127.0.0.1:8000` |
| Login admin | `http://127.0.0.1:8000/admin/login` |
| Dashboard admin | `http://127.0.0.1:8000/admin/dashboard` |
| Riwayat chat | `http://127.0.0.1:8000/admin/chat-logs` |

Untuk menghentikan server, tekan `Ctrl+C` di terminal tempat `php artisan serve` berjalan.

## Akun Admin Demo

Akun berikut berasal dari `AdminSeeder`. Semua akun memakai kata sandi `admin123`.

| ID Admin | Nama |
| :--- | :--- |
| 1252001002 | Michelle |
| 1252001008 | Reyvan |
| 1252001011 | Rafif |
| 1252001003 | Sahisnu |
| 1252001006 | Hafiz |

Akun ini hanya untuk keperluan demo. Ganti kata sandi bila aplikasi dipakai di luar lingkungan belajar.

## Menjalankan Test

Jalankan seluruh test dengan perintah berikut:

```bash
php artisan test
```

Test memakai basis data SQLite di memori, sehingga tidak mengubah isi `database/database.sqlite`. Saat ini terdapat 11 test dengan 22 assertion yang mencakup filter chatbot, jawaban cadangan, endpoint chat, pencatatan log, dan pembatasan halaman riwayat chat.

## Integrasi Chatbot AI (Wajib)

Fitur chatbot memakai Ollama yang berjalan lokal di komputer sendiri. Bagian ini wajib disiapkan agar chatbot menjawab memakai model AI. Tanpa Ollama, aplikasi tetap bisa dibuka dan chatbot akan menjawab memakai data menu dari basis data dengan sumber `fallback`.

1. Pasang Ollama.

   Windows: unduh installer dari `https://ollama.com/download`, jalankan, lalu buka terminal baru dan pastikan perintah berikut bekerja:

   ```powershell
   ollama -v
   ```

   Linux:

   ```bash
   curl -fsSL https://ollama.com/install.sh | sh
   ```

2. Unduh model Qwen:

   ```bash
   ollama pull qwen3.5:0.8b
   ```

3. Pastikan layanan berjalan di `http://127.0.0.1:11434`.

   Windows (PowerShell):

   ```powershell
   Invoke-RestMethod http://127.0.0.1:11434/api/tags
   ```

   Linux:

   ```bash
   curl http://127.0.0.1:11434/api/tags
   ```

4. Periksa konfigurasi pada `.env`. Nilai default sudah sesuai dengan pengaturan di atas:

   ```env
   OLLAMA_URL=http://127.0.0.1:11434
   OLLAMA_MODEL=qwen3.5:0.8b
   ```

   Ubah `OLLAMA_URL` bila port berbeda, dan ubah `OLLAMA_MODEL` bila nama model yang tersedia berbeda.

5. Uji chatbot pada halaman katalog. Jawaban dari model akan tercatat dengan sumber `ai` pada tabel `chat_logs`. Bila muncul sumber `fallback`, periksa kembali apakah Ollama berjalan dan model sudah terunduh.

Bila model `qwen3.5:0.8b` tidak tersedia di registry Ollama, model dapat diimpor dari berkas GGUF. Siapkan berkas GGUF dan sebuah `Modelfile` berisi baris berikut:

```dockerfile
FROM ./Qwen3.5-0.8B-Q4_0.gguf
```

Lalu daftarkan model dengan nama yang sama seperti konfigurasi:

```bash
ollama create qwen3.5:0.8b -f Modelfile
```

## Troubleshooting

| Gejala | Penyebab umum | Solusi |
| :--- | :--- | :--- |
| `Address already in use` saat `php artisan serve` | Port 8000 dipakai proses lain | Jalankan `php artisan serve --port=8001` lalu buka port tersebut |
| `could not find driver` | Ekstensi `pdo_sqlite` belum aktif | Aktifkan `extension=pdo_sqlite` pada `php.ini`, lalu restart terminal |
| `Database file does not exist` | Berkas SQLite belum dibuat | Jalankan `touch database/database.sqlite` di Linux atau `New-Item database/database.sqlite -ItemType File` di Windows |
| `419 Page Expired` saat login atau chat | Token CSRF kedaluwarsa atau sesi bermasalah | Muat ulang halaman, pastikan `APP_KEY` sudah dibuat, lalu hapus cookie situs |
| Gambar unggahan tidak muncul | Tautan `public/storage` belum dibuat | Jalankan `php artisan storage:link` |
| Chatbot selalu menjawab dengan sumber `fallback` | Ollama mati, model belum diunduh, atau `OLLAMA_URL` salah | Jalankan Ollama, unduh model, lalu cocokkan `OLLAMA_URL` dan `OLLAMA_MODEL` di `.env` |
| Jawaban chatbot lambat | Model berjalan di CPU tanpa akselerasi GPU | Tunggu jawaban pertama, atau gunakan perangkat dengan GPU yang didukung |
| Data menu kosong setelah setup | Seeder belum dijalankan | Jalankan `php artisan db:seed --class=MenuSeeder` |

## Catatan Pengembangan

- Berkas `.env` tidak boleh di-commit karena berisi konfigurasi lokal.
- Folder `.agents` diabaikan oleh Git dan hanya dipakai untuk catatan kerja pengembang.
- Runtime Ollama dan berkas model berukuran besar tidak disimpan di repositori.
- Aset tampilan dimuat lewat CDN, sehingga tidak ada perintah build aset yang perlu dijalankan.
- `DatabaseSeeder` bawaan Laravel tidak memanggil `AdminSeeder` dan `MenuSeeder`. Keduanya harus dijalankan manual.
- Data menu demo pada `MenuSeeder` memakai status `Ready`, sedangkan validasi form admin memakai `Tersedia` dan `Habis`. Nilai status perlu disamakan bila fitur status akan dirapikan.
