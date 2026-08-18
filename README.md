# Creatix ERP & Institute Management System

<div align="center">

![Creatix ERP](https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1200&auto=format&fit=crop)

**Next-Generation Education ERP & Dynamic Institute Web Platform**  
*Built with Laravel, React 19, Inertia.js, Tailwind CSS, & GSAP*

[![Laravel](https://img.shields.io/badge/Laravel-11.x%20%2F%2012.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![React](https://img.shields.io/badge/React-19-61DAFB?style=for-the-badge&logo=react&logoColor=black)](https://react.dev)
[![Inertia.js](https://img.shields.io/badge/Inertia.js-3.6-9553E9?style=for-the-badge&logo=inertia&logoColor=white)](https://inertiajs.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

</div>

---

## 📖 Overview

**Creatix ERP** is a full-featured, enterprise-grade Institute ERP & Digital Experience platform designed for technical academies, universities, and training centers. It bridges modern front-facing public web pages with high-performance operational ERP modules for Administrators, Teachers, Students, Staff, Receptionists, and Sales/Counseling teams.

---

## ✨ Key Features & Architecture

### 1. 🌐 Public Website & CMS (Dynamic Content Management)
- **High-Converting Hero Slider**: Fully customizable slide banners with interactive tech badges, gradient glows, statistics, CTA triggers, and live preview.
- **Dynamic Course Catalog**: Filterable courses across AI/ML, Full-Stack, Cloud & DevOps, Cybersecurity, Data Science, and UI/UX Design.
- **Interactive Admissions & Contact**: Multi-step inquiry funnel and direct counseling booking.
- **Rich Media Gallery & Testimonials**: Dynamic student placement showcases and alumni feedback.
- **Site Settings & Stats Engine**: Admin-controlled key-value configurations with transparent caching.

### 2. ⚡ Role-Based ERP Management Modules
- **Admin Dashboard**: Full institute oversight, user role management, batch scheduling, audit logging, and financial analytics.
- **Student Portal**: Course timelines, online assignment submissions, fee ledger & receipts, attendance tracking, and test results.
- **Teacher Portal**: Class schedules, batch tracking, attendance check-in/check-out, student grading, and feedback remarks.
- **Staff & Receptionist Hub**: QR code attendance, leave workflows, task management, and material disbursement.
- **Sales & CRM Pipeline**: Lead capture, follow-up scheduling, conversion funnel analytics, and fee discount approvals.
- **Multi-Role Onboarding**: Guided onboarding flows tailored for every role.

### 3. 🎨 Design Aesthetics & UI Experience
- **Color Palette**: Dark-mode-first aesthetic with Creatix Cyan (`#00A3FF`), Crimson Red (`#E52E2E`), and Gold Yellow (`#FACC15`).
- **Glassmorphism & Micro-animations**: Modern backdrop blur cards, glowing borders, and smooth GSAP ScrollTrigger transitions.
- **Instant SPA Navigation**: Powered by Inertia.js React with zero full-page reloads.

---

## 🔒 Security & Best Practices

- **CSRF Protection**: Token validation on all mutating HTTP state requests.
- **Role-Based Access Control (RBAC)**: Multi-guard authentication with middleware barriers (`auth`, `role`, `HandleInertiaRequests`).
- **Input Validation & Sanitization**: Dedicated Form Requests for all dynamic mutations.
- **Environment Isolation**: Sensitive credentials and environment configurations strictly excluded from source control.
- **Query Protection**: Eloquent ORM parameterized queries preventing SQL injection.

---

## 🛠️ Technology Stack

| Layer | Technologies Used |
|---|---|
| **Backend Framework** | Laravel 11.x / 12.x (PHP 8.2+) |
| **Frontend Framework** | React 19, Inertia.js React (`@inertiajs/react`) |
| **Styling & Icons** | Tailwind CSS, Lucide React Icons (`lucide-react`) |
| **Animation Engine** | GSAP 3.15 with ScrollTrigger |
| **Build Tooling** | Vite 5.x, Laravel Vite Plugin |
| **Database** | MySQL / MariaDB |

---

## 🚀 Getting Started

### Prerequisites
- PHP >= 8.2
- Composer >= 2.x
- Node.js >= 18.x & npm
- MySQL Server

### Installation Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/Jai1618/creatix-erp.git
   cd creatix-erp
   ```

2. **Install Backend Dependencies**
   ```bash
   composer install
   ```

3. **Install Frontend Dependencies**
   ```bash
   npm install
   ```

4. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Update your database credentials in `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).*

5. **Run Migrations & Seed Default Data**
   ```bash
   php artisan migrate --seed
   php artisan db:seed --class=WebsiteContentSeeder
   ```

6. **Start the Development Servers**
   - In terminal 1 (Laravel backend):
     ```bash
     php artisan serve
     ```
   - In terminal 2 (Vite frontend):
     ```bash
     npm run dev
     ```

7. **Access the Application**
   - Public Website: `http://127.0.0.1:8000/`
   - Admin Portal: `http://127.0.0.1:8000/admin`
   - Login: `http://127.0.0.1:8000/login`

---

## 📂 Project Structure

```
creatix-erp/
├── app/
│   ├── Contracts/              # SOLID Service Interfaces
│   ├── Http/
│   │   ├── Controllers/        # Public, Admin, Staff, Student, Teacher, Sales Controllers
│   │   ├── Middleware/         # HandleInertiaRequests & Auth Middleware
│   │   └── Requests/           # Validated Form Request classes
│   ├── Models/                 # Eloquent Data Models
│   └── Services/Website/       # Business Logic & CMS Services
├── database/
│   ├── migrations/             # Schema definitions
│   └── seeders/                # Default institute & dynamic content seeders
├── resources/
│   ├── js/
│   │   ├── Components/         # Reusable React UI Components & Sliders
│   │   ├── Layouts/            # PublicLayout, AdminLayout, Portal Layouts
│   │   ├── Pages/              # Inertia React Views (Public, Admin, Portals)
│   │   └── app.jsx             # React Inertia client bootstrap
│   └── views/
│       └── app.blade.php       # Single-entry Blade template with Tailwind & Fonts
├── routes/
│   └── web.php                 # Web & ERP portal routes
└── vite.config.js              # Vite React configuration
```

---

## 📄 License
This project is licensed under the [MIT License](LICENSE).
