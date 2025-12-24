# URL Shortener (Laravel 11)

Multi-company URL Shortener built using **Laravel 11** + **SQLite**, with authentication and role-based authorization.

## Requirements Covered

### Roles

The app seeds these roles:

- SuperAdmin
- Admin
- Member
- Sales
- Manager

### Authentication

- Login / Logout via Laravel Breeze

### Invitations

- **SuperAdmin** can invite an **Admin** in a **new company**
- **Admin** can invite a **Member** in their **own company**

### URL Shortener

- **Admin/Member cannot create short urls** (tests included)
- **SuperAdmin cannot create short urls** (tests included)
- **Admin** sees short urls **not created in their own company**
- **Member** sees short urls **not created by themselves**
- Short urls are **not publicly resolvable** (auth required), and when logged in they **redirect to the original url**

## Local Setup

### 1) Install dependencies

```bash
composer install
```

### 2) Environment

Copy env:

```bash
copy .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

### 3) Database (SQLite)

Create sqlite file:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Run migrations + seeder:

```bash
php artisan migrate
php artisan db:seed
```

### 4) Frontend build

```bash
npm install
npm run build
```

### 5) Run server

```bash
php artisan serve
```

Open: `http://127.0.0.1:8000`

## Default Seeded Account

Seeder creates a SuperAdmin using **raw SQL**:

- Email: `superadmin@example.com`
- Password: `password`

## Running Tests

```bash
php artisan test
```

## AI Usage

- Used Cascade (AI coding assistant) to scaffold Laravel project structure, migrations, controllers, policies/gates, Blade views, and feature tests.
