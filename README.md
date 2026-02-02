# Ahlan Dev Agency

**Ahlan Dev Agency** is a premium digital agency website built with modern technologies. It features a high-end responsive design, a robust admin dashboard for content management, and full localization support (Bahasa Indonesia & English).

## 🚀 Features

- **Premium Frontend:** Glassmorphism design, GSAP animations, and fully responsive layout (Mobile/Tablet/Desktop).
- **Complete Admin Panel:** Manage Projects, Service Offerings, Blog Posts, Testimonials, and Subscribers.
- **Inquiries Management:** Integrated contact form with database storage and admin dashboard notifications.
- **Localization:** Multi-language support with automatic locale detection.
- **Dynamic Statistics:** Homepage counters (Projects, Clients, Years) automatically synced with database records.
- **SEO Optimized:** Dynamic meta tags and OpenGraph support for sharing.

## 🛠 Tech Stack

- **Framework:** Laravel 12
- **Styling:** TailwindCSS
- **Interactivity:** AlpineJS & GSAP (GreenSock)
- **Database:** MySQL

## 📦 Installation Guide

Follow these steps to set up the project locally:

1.  **Clone the Repository**

    ```bash
    git clone https://github.com/yourusername/ahlandev.git
    cd ahlandev
    ```

2.  **Install Dependencies**

    ```bash
    composer install
    npm install
    npm run build
    ```

3.  **Environment Configuration**
    Copy the example environment file and configure your database:

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    _Open `.env` and update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` matches your local MySQL setup._

4.  **Database Setup**
    Run migrations and seed default data (Admin account & Dummy content):

    ```bash
    php artisan migrate --seed
    ```

5.  **Run the Application**
    ```bash
    php artisan serve
    ```
    The site will be available at `http://localhost:8000`.

## 🔑 Admin Access

To access the backend management dashboard:

- **URL:** `http://localhost:8000/admin/login`
- **Email:** `admin@ahlandev.com`
- **Password:** `password123`

## 📧 Email Configuration

By default, the system is configured to use the `log` driver for emails (safe for local dev). Verification emails or contact notifications will be written to `storage/logs/laravel.log`.

To use real emails, update `MAIL_MAILER` in `.env` to `smtp` and provide your credentials.

---

&copy; 2026 Ahlan Dev Agency. All rights reserved.
