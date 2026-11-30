# Inventaris Umum & IT

## Instalasi

1. Salin folder proyek, misalnya ke `D:\inventaris`, lalu buka Terminal Laragon di folder itu:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Buat database kosong `inventaris` (HeidiSQL / phpMyAdmin).
3. Sesuaikan `.env` bila perlu (bawaan: user `root` tanpa password):
   ```
   APP_URL=http://IP-SERVER:8082
   QR_URL=http://IP-SERVER:8082        # alamat tetap untuk stiker QR (IP tetap / domain, bukan nama laptop)
   DB_DATABASE=inventaris
   HALODEK_URL=http://IP-SERVER:8081
   INVENTARIS_API_TOKEN=token-acak-minimal-16-karakter   # sama persis dengan di .env HaloDek
   ```
4. Buat tabel dan akun awal:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan di port **8082**:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8082
   ```
   Atau lewat Apache Laragon: `Listen 8082` + VirtualHost `*:8082` dengan `DocumentRoot` ke folder `public`. Izinkan port 8082 di Windows Firewall.
   
7. Login, buka menu **Pengguna**, klik **Ambil Sekarang** untuk mengambil data pegawai dan struktur organisasi dari HaloDek. Lalu **Beri Akses**: peran dan regu otomatis sama dengan di HaloDek, password awal = NIK.
=======
6. Login, buka menu **Pengguna**, klik **Ambil Sekarang** untuk mengambil data pegawai dan struktur organisasi dari HaloDek.

**Login awal:** NIK `00001`, password `00001`. Segera ganti password.

## Data contoh (opsional)

Kedua aplikasi harus menyala. Jalankan Inventaris dulu:

```bash
# di folder Inventaris
php artisan inventaris:data-contoh
# di folder HaloDek
php artisan halodek:data-contoh
```

Semua data dihapus dan diganti data contoh. Password akun contoh = NIK.

## Memperbarui

Timpa file proyek (kecuali `.env`), lalu:

```bash
composer install
php artisan migrate
php artisan optimize:clear
```
