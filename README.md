# StokBot

Sistem manajemen stok toko berbasis web (Laravel) dengan **Asisten Stok**, yaitu bot chat berbasis aturan (tanpa AI) yang bisa mengecek stok dan mencatat barang masuk/keluar lewat perintah singkat.

## Fitur

- **Dashboard + Asisten Stok**: lampu status rak (aman / menipis / kritis), ticker ringkasan, tugas bot, dan chat dengan konfirmasi sebelum data berubah.
- **Stok produk**: CRUD produk (admin), pencarian, filter kategori, rak, dan status. Stok = jumlah seluruh batch.
- **Batch & kedaluwarsa**: barang keluar memakai aturan **FEFO** (yang paling cepat kedaluwarsa keluar duluan); batch kedaluwarsa tidak bisa dijual, hanya dibuang.
- **Masuk-Keluar**: riwayat pergerakan stok dengan filter tanggal, jenis, dan produk.
- **Stock opname**: hitung fisik, selisih otomatis, koreksi stok saat opname diselesaikan, dan akurasi opname.
- **Purchase Order**: draf PO otomatis dari saran stok menipis (per supplier), status draf, dipesan, diterima (otomatis membuat batch), atau batal.
- **Laporan** (admin): ringkasan periode, analisis ABC, nilai persediaan per kategori, barang tidak bergerak, ekspor CSV.
- **Kelola** (admin): supplier, pengguna (tambah, ubah, reset password, aktif/nonaktif), dan log aktivitas.
- **Peran**: `admin` (semua fitur) dan `staf` (petugas gudang: stok, pergerakan, opname, terima PO).

## Menjalankan

**Windows/XAMPP: klik dua kali `MULAI.bat`** (otomatis composer install, database, dan membuka aplikasi). Langkah manual:

Butuh PHP 8.2+ (cocok dengan XAMPP), Composer, dan ekstensi `pdo_sqlite`.

```bash
composer install            # tanpa composer.lock, Composer akan memilih versi terbaru yang cocok
cp .env.example .env            # Windows PowerShell: copy .env.example .env
php artisan key:generate
touch database/database.sqlite   # Windows PowerShell: New-Item database\database.sqlite -ItemType File
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@stokbot.test` | `password11` |
| Petugas gudang | `staf@stokbot.test` | `password22` |

Ganti password kedua akun ini sebelum dipakai sungguhan. Data demo bisa diulang kapan saja dengan `php artisan migrate:fresh --seed`.

## Perintah Asisten Stok

| Ketik | Fungsi |
|---|---|
| `cek susu` | stok, rak, dan ED terdekat |
| `masuk 24 susu uht ed 2027-03-01 harga 7000` | catat barang masuk |
| `keluar 3 minyak` | barang keluar (FEFO) |
| `buang 2 yogurt` | catat barang rusak/dibuang |
| `menipis`, `kedaluwarsa`, `laporan` | ringkasan cepat |
| `buat po` | draf PO otomatis (admin) |

Perintah yang mengubah data selalu meminta konfirmasi dulu (berlaku 10 menit).

## Pengujian

```bash
php artisan test
```

Mencakup aturan FEFO, penolakan batch kedaluwarsa, opname, status stok, hak akses admin/staf, dan pengelolaan pengguna.

## Catatan teknis

- Zona waktu default `Asia/Jakarta` dan bahasa `id` (ubah lewat `APP_TIMEZONE` / `APP_LOCALE` di `.env`).
- Semua perubahan stok lewat `app/Services/StockService.php`; logika bot ada di `app/Services/BotService.php`.
- Tampilan memakai `public/css/stokbot.css` dan `public/js/*.js` langsung (tanpa build Vite).
