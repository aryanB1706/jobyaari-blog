# Jobyaari Blog Management System

## Live Project Links & Credentials

Live Website: http://jobyaari-blog.great-site.net

Admin Login URL: http://jobyaari-blog.great-site.net/admin/login

Admin Email: admin@admin.com

Admin Password: password

GitHub Repository: https://github.com/aryanB1706/jobyaari-blog

A Laravel-based Blog Management System with an admin panel, public blog frontend, image uploads, responsive pages, and AJAX filtering for blog listings.

## Features

- Admin login system using Laravel authentication
- Admin blog CRUD operations
- Create, edit, delete, and list blog posts
- Blog image upload support
- Public blog listing page
- Public blog detail page
- AJAX blog filtering without page reload
- Search filter for blog title, description, and content
- Category filter dropdown
- Published date filter
- Responsive UI for mobile, tablet, and laptop screens
- Bootstrap 5 based admin and frontend views

## Tech Stack

- PHP
- Laravel
- MySQL
- HTML
- CSS
- Bootstrap 5
- jQuery
- AJAX

## Project Setup

### 1. Clone the Repository

```bash
git clone <repository-url>
cd jobyaari-blog
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Create Environment File

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

Open `.env` and update your database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jobyaari_blog
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in MySQL:

```sql
CREATE DATABASE jobyaari_blog;
```

### 6. Run Migrations

```bash
php artisan migrate
```

To create the default admin user from the seeder:

```bash
php artisan db:seed
```

Or run both together:

```bash
php artisan migrate --seed
```

### 7. Create Storage Link

This is required for displaying uploaded blog images.

```bash
php artisan storage:link
```

### 8. Start Development Server

```bash
php artisan serve
```

Visit:

```text
http://127.0.0.1:8000
```

## Admin Access

Admin login URL:

```text
http://127.0.0.1:8000/admin/login
```

Default seeded admin credentials:

```text
Email: admin@example.com
Password: password
```

## Main Routes

```text
GET /                  Public blog listing page
GET /blogs/{blog}      Public blog detail page
GET /blogs/filter      AJAX blog filtering endpoint
GET /admin/login       Admin login page
GET /admin/blogs       Admin blog management page
```

## AJAX Filtering

The public blog listing page includes:

- Search bar
- Category dropdown
- Published date input

When a filter changes, jQuery sends a `GET` request to:

```text
/blogs/filter
```

Laravel filters the blog records from the database and returns updated blog card HTML as JSON. The frontend replaces the results section without refreshing the page.

## Useful Commands

```bash
php artisan migrate
php artisan migrate --seed
php artisan storage:link
php artisan route:list
php artisan view:clear
php artisan cache:clear
```

## Project Structure

```text
app/Models/Blog.php
app/Http/Controllers/BlogController.php
app/Http/Controllers/Admin/BlogController.php
app/Http/Controllers/Admin/AuthController.php
resources/views/frontend/index.blade.php
resources/views/frontend/show.blade.php
resources/views/frontend/_blog_cards.blade.php
resources/views/admin/blogs/index.blade.php
resources/views/admin/blogs/create.blade.php
resources/views/admin/blogs/edit.blade.php
routes/web.php
```
