# Island Square Boat Builders — Deployment Guide

Professional boat building website built with **Laravel 12**, **MySQL**, **Bootstrap 5**, and **AdminLTE 3**.

## Requirements

- PHP 8.2+
- Composer 2.x
- MySQL 8.0+
- Node.js (optional, for asset compilation)
- Web server (Nginx or Apache)

## Quick Start (Docker)

```bash
cd island-square-boat-builders
docker-compose up -d
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
docker-compose exec app php artisan storage:link
```

- **Website:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin/login
- **Mailpit (email testing):** http://localhost:8025

## Manual Installation

### 1. Clone & Install Dependencies

```bash
git clone <repository-url> island-square-boat-builders
cd island-square-boat-builders
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configure Environment

Edit `.env`:

```env
APP_NAME="Island Square Boat Builders"
APP_URL=https://yourdomain.mv

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=island_square_boats
DB_USERNAME=your_user
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=info@islandsquareboats.mv
ADMIN_EMAIL=admin@islandsquareboats.mv

WHATSAPP_NUMBER=9600000000
GOOGLE_ANALYTICS_ID=G-XXXXXXXXXX
```

### 3. Database Setup

```bash
# Create MySQL database
mysql -u root -p -e "CREATE DATABASE island_square_boats CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations and seed sample data
php artisan migrate --seed
php artisan storage:link
```

### 4. Run Development Server

```bash
php artisan serve
```

Visit http://localhost:8000

## Default Admin Credentials

| Field    | Value                        |
|----------|------------------------------|
| URL      | `/admin/login`               |
| Email    | `admin@islandsquareboats.mv` |
| Password | `password`                   |

**Change the admin password immediately after first login.**

## Database Schema

| Table              | Purpose                                      |
|--------------------|----------------------------------------------|
| `users`            | Admin authentication                         |
| `services`         | Boat building services (bilingual)           |
| `projects`         | Portfolio gallery with categories            |
| `blog_posts`       | News & updates blog                          |
| `testimonials`     | Customer reviews with ratings                |
| `timeline_events`  | Company journey milestones                   |
| `team_members`     | About page team                              |
| `quotations`       | Quotation requests with file attachments     |
| `contact_messages` | Contact form submissions                     |
| `settings`         | Site configuration (bilingual)               |

## Project Structure

```
app/
├── Http/Controllers/       # Frontend & Admin controllers
├── Http/Middleware/        # Locale & admin auth
├── Mail/                   # Email notifications
├── Models/                 # Eloquent models
resources/views/
├── layouts/                # Main app layout
├── partials/               # Navbar, footer, WhatsApp, chat
├── pages/                  # All frontend pages
├── admin/                  # AdminLTE dashboard views
├── emails/                 # Email templates
public/
├── css/style.css           # Marine theme stylesheet
├── js/main.js              # Interactivity (chat, filters, lightbox)
lang/
├── en/                     # English translations
├── dv/                     # Dhivehi translations
database/
├── migrations/             # Database schema
├── seeders/                # Sample data
```

## Features

### Frontend
- Responsive marine-themed design (blue, white, teak)
- Home, About, Services, Projects Gallery, Journey Timeline
- Quotation request form with file upload & tracking
- Contact page with Google Maps & form
- Testimonials, News/Blog
- Multi-language (English & Dhivehi)
- WhatsApp floating button
- Live chat support widget
- SEO optimized meta tags
- Google Analytics integration

### Admin Dashboard (`/admin`)
- AdminLTE 3 interface
- Manage projects, services, blog posts
- Manage testimonials & timeline events
- View/update quotation requests
- View contact messages
- Email notifications on new submissions

## Production Deployment (Nginx)

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name islandsquareboats.mv www.islandsquareboats.mv;
    root /var/www/island-square-boat-builders/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Production Checklist

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan storage:link
```

Set in `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

### SSL (Let's Encrypt)

```bash
sudo certbot --nginx -d islandsquareboats.mv -d www.islandsquareboats.mv
```

## Email Configuration

Quotation and contact form submissions send emails to `ADMIN_EMAIL`. For production, configure SMTP settings in `.env`. Use Mailpit (included in Docker setup) for local email testing.

## Image Management

Upload images through the admin panel. Files are stored in `storage/app/public/`. Run `php artisan storage:link` to create the public symlink.

External URLs (e.g., Unsplash placeholders in seed data) are supported via the `media_url()` helper.

## Language Support

Switch between English and Dhivehi using the navbar language toggle. Translations are in `lang/en/` and `lang/dv/`. Dhivehi pages use RTL layout direction.

## Security Notes

- Change default admin password
- Set `APP_DEBUG=false` in production
- Configure HTTPS
- Keep Laravel and dependencies updated
- Restrict `/admin` access by IP if needed

## Support

For technical support, contact your development team or refer to [Laravel Documentation](https://laravel.com/docs).
