# VietnamConnect

Vietnamese E-commerce and Content Management System built with Laravel 8.

## Project Overview

- **Framework:** Laravel 8.54
- **PHP Version:** 7.3+ / 8.0+
- **Project Type:** E-commerce + CMS (Vietnamese market)
- **Auth:** Laravel Jetstream + Sanctum + Socialite (Facebook, Google)

## Tech Stack

| Category | Package |
|----------|---------|
| Framework | Laravel 8.54 |
| Frontend | Livewire 2.5, Tailwind CSS |
| Auth | Sanctum, Jetstream, Socialite |
| Shopping | bumbummen99/shoppingcart ^4.0 |
| Editor | CKFinder 3.5.2.1, CKEditor |
| Email | PHPMailer 6.5 |
| Data Tables | mediconesystems/livewire-datatables ^0.6.8 |

## Directory Structure

```
app/
├── Http/
│   ├── Controllers/          # Frontend: Cart, Pages, Search, Mailer, Social
│   ├── Controllers/admin/    # Admin CRUD: Page, Member, Portfolio, Coupons, etc.
│   ├── Middleware/           # Auth_admin, Is_admin custom middleware
│   └── Lib/                  # Business logic: Order_lib, Product_lib, Coupon_lib
├── Models/                   # 27 Eloquent models
├── Helpers/                  # Helper.php, FrontEnd.php
└── Scopes/                   # where_language global scope for multilingual
```

## Key Features

1. **Multi-language Support** - Vietnamese, French, English, Spanish via `language` model + `where_language` scope
2. **E-commerce** - Products, Orders, Coupons, Cart with color/size variants
3. **CMS** - Posts, Portfolio, Pages, FAQ, Contact management
4. **Admin Dashboard** - Full CRUD for all entities
5. **Social Auth** - Facebook, Google login via Socialite

## Quick Start

```bash
# Install dependencies
composer install
npm install

# Copy env and generate key
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Start server
php artisan serve
```

## Admin Access

- URL: `/admin`
- Login: `/admin/login`
- Middleware: `Auth_admin` (checks `Auth::check()` + `Level > 0`)

## Language Switch

Routes: `/language/{lang}` (frontend) and `/admin/language/{lang}` (admin)

## API Routes

- `/api/categories` - Category search (terms with taxonomy `tintuc`)
- `/api/news` - News post search
- `/api/pages` - Page search

## Database Models (27 total)

**E-commerce:** Product, Order, Coupon, Coupon_detail, Order_Coupons_Product, ProductLike, ReviewProduct, Brand, Color, Size, product_color_size

**CMS:** Posts, Portfolio, Terms, Terms_posts, Member, Contact, Faq, Faq_Answer, PopupListBuy

**System:** User, Usernewsletter, language, Config

## Notes

- Vietnamese content throughout the application
- Custom `where_language` scope auto-filters by current locale
- Admin uses separate auth system from frontend (Auth_admin middleware)
- CKFinder configured for file/image browsing in admin