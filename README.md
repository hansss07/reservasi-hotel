<div align="center">

# 🏨 HOTEL RESERVATION SYSTEM

### Sistem Reservasi Hotel Berbasis Web

<p>
  <b>Booking • Room Management • Reservation • Payment • User Management</b>
</p>

<br>

<img src="https://img.shields.io/badge/Laravel-10-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white"/>
<img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white"/>

<br><br>

<img src="https://img.shields.io/github/stars/hansss07/reservasi-hotel?style=for-the-badge&logo=github"/>
<img src="https://img.shields.io/github/forks/hansss07/reservasi-hotel?style=for-the-badge&logo=github"/>
<img src="https://img.shields.io/github/last-commit/hansss07/reservasi-hotel?style=for-the-badge&logo=github"/>

</div>

---

## 📖 About The Project

**Hotel Reservation System** adalah aplikasi reservasi hotel berbasis web yang dikembangkan menggunakan **Laravel 10**.

Aplikasi ini dirancang untuk membantu proses pengelolaan hotel, mulai dari **pengelolaan kamar, reservasi pelanggan, pengelolaan pengguna, hingga proses pembayaran** dalam satu sistem terintegrasi.

Project ini juga dibuat sebagai implementasi pembelajaran dalam bidang **Web Development, Database Management, Software Engineering, dan System Design**.

### 🎯 Main Goal

> Membangun sistem reservasi hotel yang terstruktur, mudah digunakan, dan mampu membantu proses pengelolaan reservasi secara digital.

---

# ✨ Key Features

## 👤 Customer

Customer dapat menggunakan sistem untuk:

* 🔐 Register & Login
* 🏨 Melihat kamar yang tersedia
* 🔎 Melihat detail kamar
* 📅 Melakukan reservasi kamar
* 🧾 Melihat detail reservasi
* 💳 Melakukan proses pembayaran
* 📋 Melihat riwayat reservasi
* 👤 Mengelola profil

---

## 🧑‍💼 Resepsionis

Resepsionis memiliki akses untuk membantu operasional hotel:

* 📊 Melihat data reservasi
* 👥 Melihat data customer
* 🏨 Melihat status kamar
* 📅 Mengelola reservasi
* 🧾 Memproses data pemesanan
* 🔄 Memperbarui status reservasi

---

## 👨‍💻 Administrator

Administrator memiliki kontrol terhadap sistem:

* 📊 Dashboard
* 👥 Manajemen user
* 🏨 Manajemen kamar
* 📋 Manajemen reservasi
* 💰 Manajemen pembayaran
* 📈 Monitoring data sistem
* ⚙️ Pengelolaan data hotel

---

# 🔄 Reservation Flow

```text
                    ┌──────────────┐
                    │   CUSTOMER   │
                    └──────┬───────┘
                           │
                           ▼
                  ┌─────────────────┐
                  │ Login / Register│
                  └────────┬────────┘
                           │
                           ▼
                  ┌─────────────────┐
                  │ Browse Rooms    │
                  └────────┬────────┘
                           │
                           ▼
                  ┌─────────────────┐
                  │ Select Room     │
                  └────────┬────────┘
                           │
                           ▼
                  ┌─────────────────┐
                  │ Make Reservation│
                  └────────┬────────┘
                           │
                           ▼
                  ┌─────────────────┐
                  │ Payment Process │
                  └────────┬────────┘
                           │
                           ▼
                  ┌─────────────────┐
                  │ Confirmation    │
                  └────────┬────────┘
                           │
                           ▼
                  ┌─────────────────┐
                  │ Reservation Done│
                  └─────────────────┘
```

---

# 🏗️ System Architecture

Project menggunakan pendekatan **Laravel MVC (Model-View-Controller)**.

```text
┌──────────────────────────────────────┐
│              USER                    │
│ Customer / Resepsionis / Admin       │
└──────────────────┬───────────────────┘
                   │
                   ▼
┌──────────────────────────────────────┐
│              ROUTES                  │
│        Web Routes / Endpoints        │
└──────────────────┬───────────────────┘
                   │
                   ▼
┌──────────────────────────────────────┐
│            CONTROLLER                │
│      Business Logic & Validation     │
└──────────────────┬───────────────────┘
                   │
                   ▼
┌──────────────────────────────────────┐
│               MODEL                  │
│       Database & Application Data    │
└──────────────────┬───────────────────┘
                   │
                   ▼
┌──────────────────────────────────────┐
│              MySQL                   │
│        reservasi_hotel Database      │
└──────────────────────────────────────┘
```

---

# 🗄️ Database

Database yang digunakan dalam project:

```text
Database Name
└── reservasi_hotel
```

Beberapa entitas utama dalam sistem:

```text
Users
  │
  ├───────────────┐
  │               │
  ▼               ▼
Reservasi       Pembayaran
  │
  ▼
Kamar
```

### 📌 Main Tables

| Table        | Description                      |
| ------------ | -------------------------------- |
| `users`      | Menyimpan data pengguna dan role |
| `kamar`      | Menyimpan informasi kamar hotel  |
| `reservasis` | Menyimpan data reservasi         |
| `pembayaran` | Menyimpan informasi pembayaran   |

> Database SQL juga tersedia pada repository melalui file `reservasi_hotel.sql`.

---

# 🛠️ Tech Stack

<div align="center">

### Backend

<img src="https://skillicons.dev/icons?i=laravel,php"/>

### Frontend

<img src="https://skillicons.dev/icons?i=html,css,bootstrap,js"/>

### Database

<img src="https://skillicons.dev/icons?i=mysql"/>

### Tools

<img src="https://skillicons.dev/icons?i=git,github,vscode"/>

</div>

---

# 📂 Project Structure

Struktur utama repository mengikuti struktur aplikasi Laravel:

```text
reservasi-hotel/
│
├── 📁 app/
│   ├── Http/
│   ├── Models/
│   └── ...
│
├── 📁 bootstrap/
│
├── 📁 config/
│
├── 📁 database/
│   ├── migrations/
│   └── seeders/
│
├── 📁 public/
│
├── 📁 resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── 📁 routes/
│   └── web.php
│
├── 📁 storage/
│
├── 📁 tests/
│
├── 📄 artisan
├── 📄 composer.json
├── 📄 package.json
├── 📄 reservasi_hotel.sql
└── 📄 README.md
```

Struktur tersebut juga terlihat langsung pada repository GitHub kamu.

---

# ⚙️ Installation

## 1. Clone Repository

```bash
git clone https://github.com/hansss07/reservasi-hotel.git
```

## 2. Masuk ke Folder

```bash
cd reservasi-hotel
```

## 3. Install Composer Dependencies

```bash
composer install
```

## 4. Install NPM Dependencies

```bash
npm install
```

## 5. Copy Environment File

```bash
cp .env.example .env
```

Windows:

```bash
copy .env.example .env
```

## 6. Generate Application Key

```bash
php artisan key:generate
```

---

# 🗄️ Database Setup

Buat database MySQL:

```sql
CREATE DATABASE reservasi_hotel;
```

Kemudian konfigurasi file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reservasi_hotel
DB_USERNAME=root
DB_PASSWORD=
```

Setelah itu jalankan:

```bash
php artisan migrate
```

atau gunakan file SQL yang tersedia:

```text
reservasi_hotel.sql
```

---

# ▶️ Run The Application

Jalankan Laravel:

```bash
php artisan serve
```

Kemudian jalankan Vite:

```bash
npm run dev
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

---

# 🔐 User Roles

Sistem menggunakan konsep **Role-Based Access Control**.

```text
                 ┌─────────────┐
                 │    USER     │
                 └──────┬──────┘
                        │
           ┌────────────┼────────────┐
           ▼            ▼            ▼
       CUSTOMER     RESEPSIONIS     ADMIN
           │            │            │
           ▼            ▼            ▼
       Booking       Manage        Full
        Room       Reservation     Access
```

Setiap role memiliki hak akses yang berbeda sesuai kebutuhan sistem.

---

# 📸 Application Preview

> **Tambahkan screenshot asli aplikasi di bawah ini.**

Contoh layout:

<div align="center">

### 🏠 Homepage

<img src="screenshots/home.png" width="850"/>

<br><br>

### 🔐 Login

<img src="screenshots/login.png" width="850"/>

<br><br>

### 🏨 Room Management

<img src="screenshots/rooms.png" width="850"/>

<br><br>

### 📋 Reservation

<img src="screenshots/reservation.png" width="850"/>

<br><br>

### 📊 Dashboard

<img src="screenshots/dashboard.png" width="850"/>

</div>

---

# 🧪 Testing

Project juga menyediakan struktur `tests` Laravel untuk mendukung pengujian aplikasi.

Contoh menjalankan testing:

```bash
php artisan test
```

---

# 🔮 Future Improvements

Beberapa pengembangan yang dapat ditambahkan:

* [ ] 💳 Payment Gateway Integration
* [ ] 📧 Email Reservation Confirmation
* [ ] 📱 Responsive Mobile UI
* [ ] 📊 Advanced Dashboard Analytics
* [ ] 🔔 Reservation Notifications
* [ ] 🧾 Automatic Invoice
* [ ] 🔍 Advanced Room Search
* [ ] 📅 Calendar-Based Booking
* [ ] 🔐 Two-Factor Authentication
* [ ] ☁️ Cloud Deployment

---

# 🎓 Learning Outcomes

Melalui project ini, beberapa konsep yang dipelajari meliputi:

```text
Laravel
   │
   ├── MVC Architecture
   ├── Routing
   ├── Controllers
   ├── Models
   ├── Blade Template
   ├── Authentication
   ├── Database Migration
   ├── CRUD
   ├── Role Management
   ├── Validation
   └── Testing
        │
        ▼
   Real World Application
```

---

# 📈 Project Status

<div align="center">

| Component          | Status |
| :----------------- | :----: |
| 🏗️ Backend        |    ✅   |
| 🗄️ Database       |    ✅   |
| 👤 User Management |    ✅   |
| 🏨 Room Management |    ✅   |
| 📋 Reservation     |    ✅   |
| 💳 Payment         |   🚧   |
| 🧪 Testing         |   🚧   |
| ☁️ Deployment      |   🔮   |

</div>

---

# 👨‍💻 Developer

<div align="center">

<img src="https://github.com/hansss07.png" width="120"/>

## Ahmad Raihan

### Software Engineering Student

Web Development • Mobile Development • Database • Cyber Security

<br>

<a href="https://github.com/hansss07">
<img src="https://img.shields.io/badge/GitHub-hansss07-181717?style=for-the-badge&logo=github&logoColor=white"/>
</a>

</div>

---

# ⭐ Support This Project

Jika repository ini membantu atau menarik bagi kamu, jangan lupa memberikan **⭐ Star**.

<div align="center">

### 🏨 HOTEL RESERVATION SYSTEM

**Plan • Book • Stay**

<br>

Made with ❤️ using **Laravel & MySQL**

<br>

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0f172a,50:2563eb,100:0ea5e9&height=120&section=footer"/>

</div>
