# SchoolSphere School Management System

SchoolSphere is a complete Laravel Blade based School Management System and Student Portal for local schools. It manages students, teachers, parents, classes, sections, subjects, attendance, exams, marks, fees, notices, leaves, dashboards, and PDF reports from one responsive SaaS-style interface.

## Tech Stack

- Backend: PHP 8.2+, Laravel 12
- Frontend: Laravel Blade, HTML, CSS, JavaScript
- UI: Bootstrap 5, Bootstrap Icons
- Charts: Chart.js
- Animations: AOS and CSS transitions
- Reports: DomPDF via `barryvdh/laravel-dompdf`
- Database: MySQL for deployment, SQLite compatible for quick local testing
- Architecture: traditional Laravel web app, no React, no Vue, no Node/Vite build pipeline

## Main Features

- Role-based authentication for Super Admin, School Admin, Teacher, Student, and Parent
- Admin dashboard with cards, charts, quick actions, recent notices, recent admissions, fee metrics, and AI Insights coming-soon cards
- Student, teacher, and parent CRUD with photo uploads and portal accounts
- Class, section, subject, class-subject, and teacher-subject management
- Attendance marking by date, class, and section with reports
- Exams, marks entry, grading, result reports, and report-card PDFs
- Fee assignment, payment tracking, partial/paid/unpaid/overdue statuses, and receipt PDFs
- Notice board with role/class audience and priority badges
- Student/parent leave requests with admin/teacher approval
- Settings for school name, logo, address, phone, email, academic year, currency, and report footer
- Feature tests covering landing page, login redirects, and role protection

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Then open:

```text
http://127.0.0.1:8000
```

## Database Setup

Create a MySQL database named:

```sql
CREATE DATABASE school_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Configure `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_management_system
DB_USERNAME=root
DB_PASSWORD=
```

Run:

```bash
php artisan migrate:fresh --seed
```

## Default Login Credentials

| Role | Email | Password |
| --- | --- | --- |
| Super Admin | `superadmin@example.com` | `password` |
| School Admin | `admin@example.com` | `password` |
| Teacher | `teacher@example.com` | `password` |
| Student | `student@example.com` | `password` |
| Parent | `parent@example.com` | `password` |

## How To Test Each Role

1. Visit `/login`.
2. Log in as `admin@example.com` to test CRUD, attendance, marks, fees, notices, leaves, reports, and settings.
3. Log in as `teacher@example.com` to test assigned classes, assigned subjects, attendance entry, marks entry, notices, students, and leave approvals.
4. Log in as `student@example.com` to test profile, attendance, marks, fees, notices, leave requests, and report-card download.
5. Log in as `parent@example.com` to test child profile, child attendance, child result, child fees, notices, leave requests, and report-card download.
6. Log in as `superadmin@example.com` to test system overview.

## Testing

```bash
php artisan test
```

Current smoke coverage verifies:

- Public landing page loads
- School admin login redirects to admin dashboard
- Student login redirects to student dashboard
- Student cannot access admin dashboard

## Important Folders

```text
app/Http/Controllers       Controllers for dashboards, CRUD modules, portals, reports
app/Http/Middleware        Role-based access middleware
app/Models                 Eloquent models and relationships
database/migrations        MySQL-ready schema
database/seeders           Roles, school, users, students, teachers, parents, academics, fees, marks
public/assets              CSS, JavaScript, and generated hero/dashboard assets
resources/views            Blade layouts, public pages, dashboards, portals, reports
routes/web.php             Named web routes and role-protected groups
tests/Feature              Smoke tests for portal behavior
```

## Future Improvements

- AI weak-subject detection
- Attendance risk alerts
- Parent-friendly progress summaries
- WhatsApp/SMS notifications
- Online fee payments
- Multi-school SaaS subscription billing
- Mobile app companion
- Teacher assistant for remarks and notice drafting
