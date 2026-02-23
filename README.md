# Edu Platform Backend

Production-ready REST API backend built with Laravel 11 and PostgreSQL.

## Features
- Unified user table with role-based access control (IT, Doctor, Assistant, Student).
- Token-based authentication using Laravel Sanctum.
- Comprehensive management for departments, academic years, batches, and subjects.
- Academic content management: Lectures, Sections, Quizzes, Tasks.
- Student features: Enrollment, Task submission, Notifications.
- Community: Posts, Comments, Reactions.
- Auto-enrollment logic and Artisan command.

## Requirements
- PHP 8.2+
- PostgreSQL
- Composer

## Setup Instructions

1. **Install Dependencies**:
   ```bash
   composer install
   ```

2. **Environment Configuration**:
   ```bash
   cp .env.example .env
   # Update DB_CONNECTION=pgsql and other DB_* variables in .env
   ```

3. **Generate App Key**:
   ```bash
   php artisan key:generate
   ```

4. **Run Migrations and Seed**:
   ```bash
   php artisan migrate --seed
   ```

5. **Install API scaffolding (if needed)**:
   ```bash
   php artisan install:api
   ```

6. **Run Serve**:
   ```bash
   php artisan serve
   ```

## Auto-Enrollment Command
To auto-enroll students into their department subjects:
```bash
php artisan enroll:auto --department={id}
```

## Running Tests
```bash
php artisan test
```
