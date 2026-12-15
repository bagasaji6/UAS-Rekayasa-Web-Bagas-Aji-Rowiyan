# Museum Nusantara

Aplikasi Laravel 12 untuk UAS Rekayasa Web, Paket Soal 3. Digit terakhir NIM **6** digunakan untuk kategori **Data Koleksi Museum**.

## Fitur

- Halaman publik responsif untuk menampilkan koleksi museum.
- Detail koleksi dan koleksi serupa berdasarkan kategori.
- Login admin menggunakan `username` dan `password`.
- CRUD koleksi lengkap dengan upload gambar dan validasi.
- DataTables berbahasa Indonesia.
- Export laporan koleksi ke PDF.
- Database MySQL `db_uas_nim`.
- Konfigurasi deployment Wasmer Edge.

## Kolom Data

Tabel `koleksis` memiliki kolom wajib:

- `id_koleksi`
- `gambar`
- `nama_koleksi`
- `tahun`
- `kategori`
- `lokasi_penyimpanan`
- `asal_koleksi`
- `deskripsi` (kolom pendukung)

## Menjalankan Lokal

1. Pastikan PHP 8.3+, Composer, Node.js, dan MySQL aktif.
2. Buat database MySQL bernama `db_uas_nim`.
3. Jalankan:

```powershell
cd "C:\uas rekayasa web\crud_uas_nim"
composer install
npm.cmd install
npm.cmd run build
php artisan migrate:fresh --seed
php artisan serve
```

4. Buka `http://127.0.0.1:8000`.

Akun demo:

- Username: `admin`
- Password: `admin123`

Ganti password akun demo sebelum deployment produksi.

## Menjalankan Test

```powershell
php artisan test
vendor\bin\pint --test
```

## Deploy ke Wasmer.io

### 1. Instal Wasmer CLI

```powershell
iwr https://win.wasmer.io -useb | iex
```

Tutup dan buka ulang terminal, lalu cek:

```powershell
wasmer --version
```

### 2. Login

```powershell
wasmer login
```

Ikuti petunjuk browser untuk membuat atau memilih akun Wasmer.

### 3. Buat APP_KEY

```powershell
php artisan key:generate --show
```

Salin hasilnya, lalu ganti nilai `REPLACE_WITH_YOUR_GENERATED_APP_KEY` di [app.yaml](app.yaml). Jangan membagikan atau menyimpan APP_KEY pada sumber publik.

### 4. Deploy

```powershell
cd "C:\uas rekayasa web\crud_uas_nim"
wasmer deploy
```

Pilih namespace akun dan nama aplikasi saat diminta. Wasmer akan membuat database MySQL, mem-publish package, dan membuka URL `https://<nama-aplikasi>-<namespace>.wasmer.app`.

### 5. Update Deployment

```powershell
wasmer deploy
```

### 6. Cek Aplikasi

```powershell
wasmer app info museum-nusantara
```

Saat pertama dibuka, aplikasi akan menjalankan migrasi dan seeding otomatis. Database Wasmer menyediakan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, dan `DB_PASSWORD`; [public/router.php](public/router.php) memetakannya ke konfigurasi Laravel.
