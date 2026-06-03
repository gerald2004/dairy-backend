# Diary Backend API

A Laravel-based REST API for a diary application with authentication, OTP login, and user management.

---

## 🚀 Requirements

Make sure you have the following installed:

* PHP 8.2+
* Composer
* MySQL or MariaDB
* Git
* Node.js (optional, if frontend assets are used)

---

## 📥 Project Setup (Clone)

```bash
git clone https://github.com/your-username/diary-backend.git
cd diary-backend
```

---

## 📦 Install Dependencies

```bash
composer install
```

---

## ⚙️ Environment Setup

Copy the `.env` file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

## 🗄️ Database Setup

Create a database in MySQL:

```sql
CREATE DATABASE diary_backend;
```

Update `.env`:

```env
DB_DATABASE=diary_backend
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

(Optional: seed data)

```bash
php artisan db:seed
```

---

## 🔐 Sanctum Setup (API Authentication)

If not already done:

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

---

## 🚀 Start the Server

```bash
php artisan serve
```

API will be available at:

```
http://127.0.0.1:8000
```

---

## 📡 API Base URL

```
http://127.0.0.1:8000/api
```

---

## 🔑 Authentication Flow

### 1. Send OTP

```
POST /api/auth/send-otp
```

Body:

```json
{
  "phone": "+2567XXXXXXX"
}
```

---

### 2. Verify OTP

```
POST /api/auth/verify-otp
```

---

### 3. Register User

```
POST /api/auth/register
```

---

### 4. Login User

```
POST /api/auth/login
```

Returns:

* user object
* Bearer token

---

## 🔒 Protected Routes

All protected routes require:

```
Authorization: Bearer YOUR_TOKEN
Accept: application/json
```

### Example:

```
GET /api/auth/me
POST /api/auth/logout
```

---

## 🧪 Testing with Postman

1. Import collection (optional)
2. Set environment variable:

```
BASE_URL=http://127.0.0.1:8000/api
```

3. Use Bearer token from login response

---

## 🧰 Common Commands

Clear cache:

```bash
php artisan optimize:clear
```

Check routes:

```bash
php artisan route:list
```

---

## ⚠️ Important Notes

* `.env` file is NOT committed to Git
* `/vendor` folder is ignored
* Always run `composer install` after cloning
* Use `php artisan migrate` before testing APIs

---

## 👨‍💻 Developer Info

Built with:

* Laravel 12
* Sanctum Authentication
* UUID-based users
* REST API architecture

---

## 📌 Contact / Support

For setup issues, contact the project maintainer.
