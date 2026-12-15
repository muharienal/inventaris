<div align="center">

<img src="public/images/inventaris-icon.svg" alt="Inventaris" width="80">

# Inventaris Umum & IT

Asset and consumable stock management for the General Affairs & IT department of **PT Petrokopindo Cipta Selaras**: who holds what, where it is, when it needs servicing, and what is running low.

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Tests](https://img.shields.io/badge/tests-54%20passing-6C9A3B?logo=php&logoColor=white)
![Status](https://img.shields.io/badge/status-deployed-success)

</div>

---

## Overview

The department is split into four teams (IT, Facilities, Secretariat, and Security), each looking after its own equipment and supplies. Inventaris gives every team one place to register assets, track holders and locations, plan servicing, and record stock coming in and going out.

It works together with **[HaloDek](https://github.com/muharienal/halodek)**, the company's support ticketing app:

```text
QR sticker on an asset ─► scan ─► asset info page ─► "Report a problem" ─► ticket in HaloDek
                                                                               │
          Asset history in Inventaris ◄── ticket status and repair details ◄──┘
```

Employee and organization data is pulled from HaloDek, so both apps share the same people and teams.

## Screenshots

| Home | Asset list |
| :---: | :---: |
| ![Home](docs/screenshots/dashboard.jpg) | ![Asset list](docs/screenshots/assets.jpg) |

<sub>All data in the screenshots is the bundled sample data.</sub>

## Features

**Assets**
- Register laptops, printers, vehicles, furniture, and other equipment with brand, model, serial number, specifications, purchase and warranty details, and photos.
- Track the holder, location, and status (in use, on loan, in repair, inactive), with a full history of transfers, loans, and returns.
- Schedule periodic servicing and record repairs.
- Print QR stickers. Scanning one opens a public, read-only asset page with a button to report a problem through HaloDek.
- Import from CSV and export to Excel.

**Consumable stock**
- Track stationery, ink and toner, spare parts, and other supplies per team, with minimum stock levels.
- Record stock in and out, including who received the items.

**Home dashboard**
- Active assets, items on loan, upcoming services, and low stock at a glance.
- Items that need attention: overdue loans, assets held by inactive employees, and services due.
- Latest stock movements.

**Administration**
- Locations, categories, and organization units, with CSV import for locations.
- User accounts with roles (superadmin, manager, team lead, staff) scoped to their team; sync employees from HaloDek.
- Activity log of every change.
- Installable as a web app (PWA).

**Security**
- Rate limiting on login, password changes, writes, and bulk operations.
- Security headers, no-store caching for private pages, and tokenized public QR links.
- Token-protected API for HaloDek (`/api/v1`).

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10 |
| Database | MySQL / MariaDB |
| Frontend | Blade, custom CSS, vanilla JavaScript |
| Integration | REST API with HaloDek (shared token) |
| Testing | PHPUnit feature tests |

## Getting Started

### Prerequisites

- PHP 8.1 or newer
- Composer
- MySQL or MariaDB

### Installation

```bash
git clone https://github.com/muharienal/inventaris.git
cd inventaris

composer install
cp .env.example .env
php artisan key:generate
```

Create an empty database named `inventaris`, adjust `.env` if needed, then:

```bash
php artisan migrate --seed
php artisan serve --host=0.0.0.0 --port=8082
```

The seeder creates the first superadmin with NIK `00001`:

- With `APP_ENV=production` (the default in `.env.example`), a **random password** is printed once in the terminal and must be changed at first login.
- With `APP_ENV=local`, the password is the NIK (`00001`), for development only.

### Connecting to HaloDek

Set these in `.env` (the token must be identical in both apps):

```env
APP_URL=http://SERVER-IP:8082
QR_URL=http://SERVER-IP:8082          # fixed address printed on QR stickers
HALODEK_URL=http://SERVER-IP:8081
INVENTARIS_API_TOKEN=random-token-of-at-least-16-characters
```

Generate a token with `php -r "echo bin2hex(random_bytes(24));"`. Then open **Pengguna** (Users) and click **Ambil Sekarang** (Fetch now) to pull employees and the organization structure from HaloDek.

For HTTPS on Laragon, see [`deploy/laragon-https.conf.example`](deploy/laragon-https.conf.example).

### Sample Data (Optional)

With both apps running:

```bash
php artisan inventaris:data-contoh     # in the Inventaris folder
php artisan halodek:data-contoh        # in the HaloDek folder
```

This **deletes all data** and loads sample data. Sample account passwords are the same as their NIK.

### Updating

Replace the project files (keep `.env`), then:

```bash
composer install
php artisan migrate
php artisan optimize:clear
```

### Running Tests

```bash
php vendor/bin/phpunit
```

## Artisan Commands

| Command | Description |
| --- | --- |
| `inventaris:sinkron-karyawan` | Sync employees from HaloDek through the API |
| `inventaris:impor-halodek` | Move locations, categories, and items from an older HaloDek database |
| `inventaris:data-contoh` | Reset everything and load sample data |

## Project Structure

```text
app/
├── Console/Commands/       # HaloDek sync and import, sample data
├── Http/Controllers/       # assets, stock, QR check page, users, API for HaloDek
├── Http/Middleware/        # roles, API token, security headers
├── Models/                 # Asset, Consumable, Location, OrgUnit, AuditLog, ...
└── Services/               # employee sync and other business logic
database/seeders/           # teams, first admin, sample data
deploy/                     # Laragon HTTPS example
resources/views/
tests/Feature/
```

## Author

**Muhammad Arienal Haq** ([@muharienal](https://github.com/muharienal)), IT, PT Petrokopindo Cipta Selaras
