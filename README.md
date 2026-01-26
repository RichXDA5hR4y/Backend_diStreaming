# 🗄️ Backend - diStreaming

**diStreaming API** adalah layanan backend yang menyediakan RESTful API untuk platform streaming film. Repositori ini menangani logika bisnis, autentikasi pengguna, dan manajemen data film yang dikonsumsi oleh aplikasi Frontend.

![Project Status](https://img.shields.io/badge/status-active-success.svg)
![License](https://img.shields.io/badge/license-MIT-blue.svg)

## 📖 Deskripsi

Aplikasi sisi server ini dibangun untuk mengelola ekosistem *diStreaming*. Berfungsi sebagai pusat data yang aman, aplikasi ini menangani permintaan dari klien, validasi data, serta interaksi dengan database untuk fitur-fitur seperti registrasi pengguna, login, dan pengambilan daftar film.

## ✨ Fitur Utama

* **RESTful API:** Endpoint standar untuk resource film, pengguna, dan kategori.
* **Authentication:** Sistem login aman menggunakan token (misal: Laravel Sanctum/Passport/JWT).
* **Database Management:** Struktur database relasional untuk menyimpan data film dan pengguna.
* **Data Seeding:** Data dummy awal untuk keperluan pengujian dan pengembangan.
* **Error Handling:** Respon error yang terstandarisasi.

## 🛠️ Tech Stack

Teknologi yang digunakan dalam pembangunan backend ini:

* **Language:** PHP
* **Framework:** Laravel *(Sesuaikan versinya, misal: v10.x)*
* **Database:** MySQL
* **API Testing:** Postman / Insomnia
* **Version Control:** Git & GitHub

## 🗄️ Akses Database

Untuk keperluan demonstrasi dan peninjauan struktur data, database proyek ini di-hosting secara live dan dapat diakses melalui tautan berikut:

> **[Akses phpMyAdmin - db_student7](http://203.194.115.210:8080/index.php?route=/database/structure&db=db_student7)**

## 📂 Struktur Database (ERD Singkat)

Aplikasi ini menggunakan skema database utama berikut:
* `users`: Menyimpan data autentikasi (nama, email, password).
* `movies`: Menyimpan detail film (judul, sinopsis, tahun, poster).
* `reviews` *(Opsional)*: Menyimpan ulasan pengguna terhadap film.

## 🚀 Cara Menjalankan (Installation)

Ikuti langkah-langkah berikut untuk menjalankan server backend di mesin lokal:

1.  **Clone repositori:**
    ```bash
    git clone [https://github.com/RichXDA5hR4y/Backend_diStreaming.git](https://github.com/RichXDA5hR4y/Backend_diStreaming.git)
    ```

2.  **Masuk ke direktori proyek:**
    ```bash
    cd Backend_diStreaming
    ```

3.  **Install dependencies (Composer):**
    ```bash
    composer install
    ```

4.  **Konfigurasi Environment:**
    * Salin file `.env.example` menjadi `.env`:
      ```bash
      cp .env.example .env
      ```
    * Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) di dalam file `.env`.

5.  **Generate App Key:**
    ```bash
    php artisan key:generate
    ```

6.  **Migrasi & Seeding Database:**
    ```bash
    php artisan migrate --seed
    ```

7.  **Jalankan Server:**
    ```bash
    php artisan serve
    ```
    Server akan berjalan di `http://localhost:8000`.

## 📡 Dokumentasi API (Contoh Endpoint)

Berikut adalah beberapa endpoint utama yang tersedia:

| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `POST` | `/api/register` | Mendaftar pengguna baru |
| `POST` | `/api/login` | Masuk dan mendapatkan token akses |
| `GET` | `/api/movies` | Mendapatkan daftar semua film |
| `GET` | `/api/movies/{id}` | Mendapatkan detail film berdasarkan ID |

*(Disarankan untuk menyertakan link dokumentasi Postman jika ada)*

## 👤 Author

**Rayneldis Richard Tandirerung, S.Inf.**
* **Role:** Freelance Programmer, Junior Full Stack Web Developer
* **GitHub:** [RichXDA5hR4y](https://github.com/RichXDA5hR4y)
  
Dibuat untuk tujuan edukasi dan portofolio pengembangan web.

Pengembangan lanjutan mungkin bisa dilakukan nanti jika diperlukan.
