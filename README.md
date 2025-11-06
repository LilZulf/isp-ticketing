# Backend Ticketing System

## Overview
Backend ini dibangun menggunakan Laravel, MySQL, dan arsitektur modular berbasis Controller–Service–Repository. Sistem menyediakan fitur autentikasi JWT, manajemen user, customer, package, dan ticketing lengkap dengan role-based authorization. Deployment menggunakan Docker untuk memastikan lingkungan yang konsisten dan mudah direplikasi.

## Requirements
- PHP 8.3+
- Composer
- MySQL

## Installation

### 1. Clone Repository
```bash
git clone https://github.com/LilZulf/isp-ticketing.git
cd ticketing-backend
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Copy Environment File
```bash
cp .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Konfigurasi Database
Sesuaikan bagian berikut pada file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=isp_ticketing
DB_USERNAME=root
DB_PASSWORD=
```

## Running

### 1. Buat database secara manual
```sql
CREATE DATABASE isp_ticketing;
```

### 2. Jalankan migration
```bash
php artisan migrate --seed
```

### 3. Jalankan server
```bash
php artisan serve
```

Server berjalan pada:
```
http://127.0.0.1:8000
```

## Authentication

Backend menggunakan JWT Authentication.  
Generate secret key dengan perintah:

```bash
php artisan jwt:secret
```

Gunakan token Bearer di setiap request yang memerlukan autentikasi.

## Available Commands

### Membersihkan cache
```bash
php artisan optimize:clear
```

### Menjalankan ulang migration
```bash
php artisan migrate:fresh --seed
```

## Project Structure (Simplified)

```
app/
  Helper/
  Interfaces/
  Repositories/
  Services/
  Http/
    Controllers/
    Middleware/
database/
  migrations/
routes/
  api.php
```
