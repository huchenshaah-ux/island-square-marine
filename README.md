# Island Square Boat Builders

Modern, professional boat building & shipyard website for **Island Square Boat Builders** — specializing in fiberglass and wooden boat construction, marine repairs, refits, and maintenance in the Maldives.

## Tech Stack

- **Laravel 12** — Backend framework
- **MySQL 8** — Database
- **Bootstrap 5** — Frontend UI
- **AdminLTE 3** — Admin dashboard
- **Blade Templates** — Server-side rendering

## Pages

| Page | URL |
|------|-----|
| Home | `/` |
| About Us | `/about-us` |
| Services | `/services` |
| Projects Gallery | `/projects` |
| Our Journey | `/our-journey` |
| Request Quotation | `/request-quotation` |
| Track Quotation | `/track-quotation` |
| Contact Us | `/contact-us` |
| Testimonials | `/testimonials` |
| News & Updates | `/news` |
| Admin Panel | `/admin` |

## Getting Started

See **[DEPLOYMENT.md](DEPLOYMENT.md)** for full installation and deployment instructions.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

**Admin login:** `admin@islandsquareboats.mv` / `password`

## License

MIT
