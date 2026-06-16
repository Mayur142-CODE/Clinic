# 🏥 Clinic Management System

A comprehensive **Clinic Management System** built with **Laravel 12** to streamline clinic operations including patient management, appointment scheduling, prescription generation, and medicine inventory.

---

## ✨ Features

### 🔐 Authentication & Authorization
- Secure login system with middleware-based route protection
- Role-based access control (Admin / Doctor)
- Guest middleware to redirect authenticated users

### 👥 Patient Management
- Add, edit, and delete patient records
- Store patient details including date of birth and joining date
- Search patients with AJAX-powered autocomplete

### 📅 Appointment Scheduling
- Create and manage appointments with token numbering system
- Assign doctors to appointments
- Track appointment status (Pending / Ongoing / Completed)
- Filter and view appointments by date and status
- Dashboard widget for ongoing appointments

### 💊 Medicine & Inventory
- Manage medicine categories
- Add, update, and remove medicines with details (name, category, dosage, price)
- Search medicines with live autocomplete

### 📝 Prescription Management
- Generate prescriptions linked to patients and appointments
- Add multiple medicines per prescription with dosage instructions
- Walk-in prescription support (without prior appointment)
- View and print prescriptions
- **PDF export** using DomPDF
- **WhatsApp sharing** integration for sending prescriptions

### 👨‍⚕️ User / Staff Management
- Manage clinic staff and doctors
- Assign doctor types/specializations
- Admin-only access via `CheckUserIdIsZero` middleware

### 📊 Dashboard
- Overview of clinic statistics
- Quick access to ongoing appointments
- Centralized navigation for all modules

---

## 🛠️ Tech Stack

| Layer       | Technology                     |
|-------------|--------------------------------|
| **Framework** | Laravel 12 (PHP 8.2+)        |
| **Database**  | SQLite (default) / MySQL     |
| **Frontend**  | Blade Templates, Vite, CSS   |
| **PDF**       | barryvdh/laravel-dompdf      |
| **PWA**       | ladumor/laravel-pwa           |
| **Testing**   | PHPUnit 11, Mockery           |

---

## 📂 Project Structure

```
Hospital/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/          # Login & authentication
│   │   │   └── admin/         # Dashboard, Patients, Appointments,
│   │   │                        Users, Medicines, Prescriptions
│   │   └── Middleware/        # Auth guards & role checks
│   └── Models/                # Eloquent models
│       ├── Patient.php
│       ├── Appointment.php
│       ├── User.php
│       ├── Medicine.php
│       ├── MedicineCategory.php
│       ├── Prescription.php
│       └── PrescriptionMedicine.php
├── database/
│   └── migrations/            # 15 migration files
├── resources/
│   └── views/
│       ├── auth/              # Login views
│       ├── admin/             # Admin panel views
│       └── layouts/           # Base layout templates
├── routes/
│   └── web.php                # All application routes
└── public/                    # Public assets
```

---

## 🚀 Getting Started

### Prerequisites

- **PHP** >= 8.2
- **Composer**
- **Node.js** & **npm**

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/Mayur142-CODE/Clinic.git
   cd Clinic
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JS dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```
   Visit **http://localhost:8000** in your browser.

> **Tip:** Use `composer run dev` to start the server, queue worker, log viewer (Pail), and Vite simultaneously.

---

## 📋 API / Route Overview

| Module              | Routes                              | Access     |
|---------------------|-------------------------------------|------------|
| **Auth**            | `GET /login`, `POST /login`, `POST /logout` | Public / Auth |
| **Dashboard**       | `GET /admin/dashboard`              | Auth       |
| **Patients**        | CRUD at `/admin/patients/*`         | Auth       |
| **Appointments**    | CRUD at `/admin/appointments/*`     | Auth       |
| **Users**           | CRUD at `/admin/users/*`            | Admin Only |
| **Medicine Categories** | CRUD at `/admin/medicine-categories/*` | Admin Only |
| **Medicines**       | CRUD at `/admin/medicines/*`        | Admin Only |
| **Prescriptions**   | Create, View, PDF, WhatsApp at `/admin/prescriptions/*` | Admin Only |

---

## 📄 License

This project is open-sourced under the [MIT License](https://opensource.org/licenses/MIT).
