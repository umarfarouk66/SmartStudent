# SmartStudent — Student Academic Management System

SmartStudent is a full-stack **Laravel 12 MVC + MySQL 8.0 + Tailwind CSS** Student Academic Management System built for university administrators, lecturers, and students.

---

## Technology Stack

- **Backend:** PHP 8.2, Laravel Framework 12
- **Database:** MySQL 8.0 (`smartstudent`)
- **Frontend:** Laravel Blade, HTML5, CSS3, Tailwind CSS v4, JavaScript
- **Testing:** PHPUnit 11 Feature & Unit Tests

---

## Installation & Setup Instructions

1. **Clone / Open the Project Directory**
   ```bash
   cd "C:\Users\Farouk\Desktop\xamp\htdocs\SMART STUDENT"
   ```
2. **Install PHP & Node Dependencies**
   ```bash
   composer install
   npm install
   npm run build
   ```
3. **Configure Environment (`.env`)**
   Update MySQL connection settings in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smartstudent
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Create Database, Generate Key, Link Storage & Seed**
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```
5. **Run the Application**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Seeded Test Accounts

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@smartstudent.edu` | `Admin@123` |
| **Lecturer** | `lecturer@smartstudent.edu` | `Lecturer@123` |
| **Student** | `student@smartstudent.edu` | `Student@123` |

---

## Project Documentation

- [Database Relationship Documentation](docs/DATABASE_DOCUMENTATION.md)
- [User Documentation](docs/USER_GUIDE.md)
- [Testing Report](docs/TESTING_REPORT.md)
