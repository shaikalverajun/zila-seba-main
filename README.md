# Zila Seba Bangladesh 🇧🇩

A high-fidelity, district-based community service platform built with Laravel 13, Filament v3, and Tailwind CSS. Zila Seba provides localized management of marketplace posts, blood donation, medical facilities, and district-level notices.

## 🚀 Key Features

### 🏢 Multi-District Moderation System
- **Independent Moderator Portal:** A premium, custom-built dashboard (`/district-panel`) for district moderators, completely decoupled from the main admin panel.
- **District-Scoped Data:** Moderators can only view and manage resources (marketplace, donors, notices) within their assigned district.
- **Real-time Analytics:** Visual stats for pending posts, active donors, and urgent blood requests.

### 🛡️ Robust Security & RBAC
- **Spatie Permissions:** Full Role-Based Access Control integrated into the Filament Admin panel.
- **Custom Policies:** Granular control over every resource action (View, Create, Edit, Delete).
- **Super Admin Bypass:** Global "Super Admin" role with unrestricted access.

### 🏥 Healthcare & Marketplace
- **Blood Donation:** Searchable donor database and urgent blood request tracking.
- **Marketplace:** Scoped community marketplace with moderation workflow.
- **Healthcare Directory:** Management of doctors and medical facilities.

## 🛠️ Tech Stack
- **Framework:** Laravel 13
- **Admin Panel:** Filament v3
- **Styling:** Tailwind CSS (with custom Glassmorphism UI)
- **RBAC:** Spatie Laravel Permission
- **Database:** SQLite (Development)

## 📦 Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/Sohagsrz/zila-seba.git
   cd zila-seba
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install && npm run dev
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database & Seeders:**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   php artisan db:seed --class=LocationSeeder
   php artisan db:seed --class=PermissionSeeder
   php artisan db:seed --class=ModeratorSeeder
   ```

## 🔐 Access Credentials

### Super Admin (Filament)
- **URL:** `/admin/login`
- **Email:** `admin@admin.com` (or create via `php artisan make:filament-user`)
- **Password:** `password`

### District Moderator (Custom Panel)
- **URL:** `/district-panel/login`
- **Email:** `mod@zila.com`
- **Password:** `password`

## 📖 License
The Zila Seba project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
