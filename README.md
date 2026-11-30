# Inventaris Umum & IT

<<<<<<< HEAD
Aplikasi pengelolaan aset dan barang habis pakai PT Petrokopindo Cipta Selaras. Terhubung dengan HaloDek lewat API. Laravel 10, tanpa npm/Node.

## Kebutuhan

- [Laragon Full](https://laragon.org/download/) (PHP 8.1+, MySQL/MariaDB, Composer)
- HaloDek sudah terpasang (sumber data pegawai)

## Instalasi

=======
Aplikasi pengelolaan aset dan barang habis pakai PT Petrokopindo Cipta Selaras. Terhubung dengan HaloDek lewat API.

## Instalasi

>>>>>>> 69acb254353c61e961edac028186c34b15f5a79a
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
<<<<<<< HEAD
6. Login, buka menu **Pengguna**, klik **Ambil Sekarang** untuk mengambil data pegawai dan struktur organisasi dari HaloDek. Lalu **Beri Akses**: peran dan regu otomatis sama dengan di HaloDek, password awal = NIK.
=======
6. Login, buka menu **Pengguna**, klik **Ambil Sekarang** untuk mengambil data pegawai dan struktur organisasi dari HaloDek.
>>>>>>> 69acb254353c61e961edac028186c34b15f5a79a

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
<<<<<<< HEAD

## Memasang di IIS (Windows Server)

Butuh: PHP 8.1+ NTS x64 (FastCGI terdaftar di IIS, misal lewat PHP Manager), modul **URL Rewrite**, Composer. File `public/web.config` sudah tersedia.

Jalankan di Git Bash **sebagai Administrator**:

```bash
APPCMD="/c/Windows/System32/inetsrv/appcmd.exe"
export MSYS_NO_PATHCONV=1

# 1. Tampilkan port 2 angka yang masih kosong (sudah mengecualikan port yang dipakai,
#    port situs IIS walau situsnya mati, dan port yang diblokir browser)
used=$( { netstat -ano | grep LISTENING | awk '{print $2}' | sed 's/.*://'; "$APPCMD" list site | grep -oE ':[0-9]+:' | tr -d ':'; } | sort -nu )
blok="11 13 15 17 19 20 21 22 23 25 37 42 43 53 67 68 69 77 79 80 87 88 95"
for p in $(seq 10 99); do echo " $used $blok " | tr '\n' ' ' | grep -qw "$p" || printf '%s ' "$p"; done; echo

# 2. Buat app pool + situs (contoh port 82; pakai salah satu dari daftar di atas)
PORT=82
"$APPCMD" add apppool /name:inventaris /managedRuntimeVersion:
"$APPCMD" add site /name:inventaris /physicalPath:"D:\inventaris\public" /bindings:http/*:$PORT:
"$APPCMD" set app "inventaris/" /applicationPool:inventaris

# 3. Izin tulis untuk IIS + buka port di firewall
icacls "D:\inventaris\storage" /grant "IIS_IUSRS:(OI)(CI)M" /T
icacls "D:\inventaris\bootstrap\cache" /grant "IIS_IUSRS:(OI)(CI)M" /T
netsh advfirewall firewall add rule name="inventaris $PORT" dir=in action=allow protocol=TCP localport=$PORT
```

Sesuaikan alamat di `.env` kedua aplikasi dengan port yang dipakai (misal `http://IP-SERVER:82`), lalu `php artisan optimize:clear`.

## Mengaktifkan HTTPS

Dibutuhkan agar tombol **Pasang Aplikasi** bisa sekali klik. Tanpa HTTPS aplikasi tetap jalan. Langkahnya sama dengan README HaloDek (sertifikat dan file `deploy/laragon-https.conf.example` cukup dipasang sekali untuk kedua aplikasi), lalu ubah `.env` Inventaris:

```
APP_URL=https://192.168.1.10:8444
QR_URL=https://192.168.1.10:8444
HALODEK_URL=https://192.168.1.10:8443
```

Jalankan `php artisan optimize:clear` dan cetak ulang stiker QR.

## Bila muncul error 500

1. Lihat log: `grep "\.ERROR" storage/logs/laravel.log | tail -n 3 | cut -c1-400`
2. MySQL mati (`actively refused`): klik **Start All** di Laragon.
3. Setelah mengubah `.env`: `php artisan optimize:clear`.

## Server sungguhan

`.env`: `APP_ENV=production`, `APP_DEBUG=false`. Jangan commit `.env` dan jangan jalankan data contoh.
=======
>>>>>>> 69acb254353c61e961edac028186c34b15f5a79a
