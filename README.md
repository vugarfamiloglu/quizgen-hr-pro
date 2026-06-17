# QuizGen HR Pro

A **quiz generator and assessment platform for HR and trainers**. Admins build quizzes with
multiple-choice and text questions, assign them to employees, and review auto-graded results;
employees take their assessments and get an instant score. Results roll up into role-aware
dashboards and a **PDF results report**.

The UI is **Examiner** — a clean light console with a deep teal primary, green-pass / rose-fail
grade colours, a score ring, and a clip-tab that collapses the rail. Light and dark themes are
both first-class.

---

## Features

### For HR / admins
- **Quiz builder** — create quizzes (category, time limit, pass score) and add
  **multiple-choice** or **text (keyword-graded)** questions with per-question points.
- **Assign** quizzes to one or more employees.
- **Results report** — every completed attempt in a filterable table, **exportable to PDF**.
- **Employee management** — create staff accounts, see their completion and average score.
- **Dashboard** — quizzes, employees, pass rate, average score, average-by-quiz chart, score
  distribution, attempts trend and recent results.

### For employees
- See assigned quizzes and take them (the answer key is never sent to the client).
- **Auto-grading** — multiple-choice by exact match, text by keyword; instant score + pass/fail.
- A personal dashboard with assigned / completed / pending counts and a score ring.

### Throughout
- Two roles (admin / employee) with a role-aware sidebar.
- Light + dark themes (persisted), **clip-tab collapse**, resizable result tables, password
  show/hide, toasts, and a **confirm modal on every destructive action and on sign-out**.

---

## Tech stack

| Layer     | Choice                                                              |
|-----------|---------------------------------------------------------------------|
| Backend   | **Laravel 12** (PHP 8.2), session auth + CSRF                       |
| Frontend  | **Vue 3** SPA (Vite, Vue Router, Chart.js) served by Laravel        |
| Database  | **MySQL** (ships ready) — **SQLite** is the zero-config default     |
| PDF       | **barryvdh/laravel-dompdf** for the results report                 |

> **Database note.** The project is built for **MySQL** (migrations and Eloquent are
> DB-agnostic). For a frictionless demo it ships configured for **SQLite** so it runs with no
> database server — switch to MySQL by editing `.env` (see below).

---

## Getting started

### Prerequisites
- PHP 8.2+, Composer, and Node.js 18+.

### Install & run

```bash
composer install
npm install
npm run build                 # build the Vue SPA into public/build

cp .env.example .env          # if you don't already have one
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --port=6500
```

Open <http://localhost:6500> and sign in.

| Role     | Email                   | Password    |
|----------|-------------------------|-------------|
| Admin/HR | `admin@quizgen.test`    | `Quiz1234!` |
| Employee | `aysel@quizgen.test`    | `Quiz1234!` |

The seeder creates 5 quizzes, 6 employees and a spread of completed attempts so every screen
is populated.

### Using MySQL

Create a database, then set in `.env`:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quizgen
DB_USERNAME=root
DB_PASSWORD=
```

Re-run `php artisan migrate:fresh --seed`.

### Develop with hot reload

```bash
# terminal 1
php artisan serve --port=6500
# terminal 2
npm run dev        # Vite dev server with HMR
```

---

## Project structure

```
.
├── app/
│   ├── Models/                # Quiz, Question, Attempt, Answer, User
│   └── Http/Controllers/      # Auth, Dashboard, Quiz, Attempt, User, Export
├── database/
│   ├── migrations/            # quizzes, questions, attempts, answers (+ users role)
│   └── seeders/DatabaseSeeder.php
├── routes/web.php             # API endpoints + SPA catch-all
├── resources/
│   ├── js/                    # Vue SPA — app.js, router, store, api, components, views
│   ├── css/app.css            # the "Examiner" design system
│   └── views/
│       ├── app.blade.php      # SPA shell
│       └── reports/results.blade.php   # dompdf report template
└── vite.config.js
```

---

## Security model

- **Auth** — Laravel session guard; all API routes run through the `web` middleware (session
  + CSRF). The Vue SPA authenticates over the same origin using the XSRF-TOKEN cookie.
- **Roles** — every admin endpoint is role-checked server-side; employees never receive the
  quiz answer key.
- Passwords are bcrypt-hashed by Laravel.

---

## License

Apache License 2.0 — see [LICENSE](LICENSE).
