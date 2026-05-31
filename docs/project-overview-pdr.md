# VietnamConnect - Project Overview & Product Development Requirements

## Project Overview

VietnamConnect is a Vietnamese E-commerce and Content Management System built on Laravel 8.54. The project serves the Vietnamese market with multi-language support and combines product catalog management with content publishing capabilities.

**Project Started:** Late 2021
**Current State:** Active development/maintenance
**Target Market:** Vietnam (primary), French-speaking, English-speaking, Spanish-speaking customers

---

## Technology Stack

| Component | Technology |
|-----------|------------|
| Framework | Laravel 8.54 |
| PHP | 7.3+ / 8.0+ |
| Frontend | Livewire 2.5, Tailwind CSS, Alpine.js |
| Auth | Laravel Sanctum, Jetstream, Socialite |
| Shopping Cart | bumbummen99/shoppingcart ^4.0 |
| Rich Text | CKFinder 3.5.2.1, CKEditor |
| Email | PHPMailer 6.5 |
| Data Tables | mediconesystems/livewire-datatables ^0.6.8 |
| Database | MySQL (via Eloquent ORM) |
| Database Dump | `database/vietnamconnect.sql` (gitignored - not pushed to GitHub) |

---

## Core Domain Models

### E-commerce Models
- **Product (Posts)** - Main product with price, sale, thumbnails
- **Order** - Customer orders
- **Coupon** - Discount codes with usage limits
- **Brand** - Product brands
- **Color** - Product color variants
- **Size** - Product size variants
- **product_color_size** - Pivot for color/size/inventory per product
- **ReviewProduct** - Product reviews
- **ProductLike** - User product favorites

### Content Models
- **Posts** - Blog posts/news articles
- **Portfolio** - Portfolio items
- **Terms** - Categories and taxonomies
- **Member** - Team members
- **Faq / Faq_Answer** - FAQ entries
- **Contact** - Contact submissions
- **PopupListBuy** - Newsletter/popup signups

### System Models
- **User** - Authenticated users (Sanctum)
- **language** - Locale definitions
- **Config** - Site configuration
- **Usernewsletter** - Newsletter subscribers

---

## Functionality Specification

### 1. Multi-Language Support
- **Implementation:** `language` model + `where_language` global scope
- **Locales:** Vietnamese (vi), French (fr), English (en), Spanish (es)
- **Routing:** `/language/{lang}` for frontend, `/admin/language/{lang}` for admin
- **Auto-filter:** All queries filter by current locale via scope

### 2. Admin Authentication
- **Middleware:** `Auth_admin` (checks `Auth::check() && Auth::user()->Level > 0`)
- **Login URL:** `/admin/login`
- **Dashboard:** `/admin` (main_admin route)
- **Logout:** `/admin/logout`

### 3. E-commerce Features
- Product catalog with color/size variants
- Shopping cart (session-based)
- Coupon system with product/order restrictions
- Order management
- Product reviews and ratings

### 4. CMS Features
- Page management with taxonomy
- Blog posts with categories
- Portfolio section
- FAQ system
- Contact form submissions
- Newsletter signup

### 5. API Endpoints
- `GET /admin/api/categories` - Category search (tintuc taxonomy)
- `GET /admin/api/news` - News post search
- `GET /admin/api/pages` - Page search

---

## Non-Functional Requirements

### Performance
- Database queries optimized with indexes
- Global language scope prevents N+1 issues
- Session-based cart for anonymous users

### Security
- CSRF protection on all forms
- Password hashing via Argon2 (Jetstream default)
- Admin middleware protects all admin routes
- File upload validation via CKFinder

### Scalability
- Eloquent relationships for data integrity
- Service classes (Lib directory) for business logic separation
- Helper classes for view utilities

---

## Project Structure

```
app/
├── Http/Controllers/
│   ├── CartController.php      - Cart operations
│   ├── PagesController.php     - Frontend pages
│   ├── SearchController.php     - Search functionality
│   ├── MailerController.php     - Email handling
│   ├── SocialController.php     - Social auth
│   └── UserController.php       - User dashboard
├── Http/Controllers/admin/
│   ├── PageController.php       - Admin CRUD (products, categories, posts, config)
│   ├── MemberController.php     - Team members
│   ├── PortfolioController.php  - Portfolio items
│   ├── Coupons.php              - Coupon management
│   ├── Donhang.php              - Order management
│   └── ...                      - Other admin controllers
├── Http/Lib/
│   ├── Order_lib.php            - Order business logic
│   ├── Product_lib.php          - Product business logic
│   ├── Coupon_lib.php           - Coupon validation
│   └── Terms_lib.php            - Taxonomy handling
├── Models/                      - 27 Eloquent models
├── Helpers/
│   ├── Helper.php               - General utilities
│   └── FrontEnd.php             - Frontend view helpers
└── Scopes/
    └── where_language.php       - Global locale filter
```

---

## Acceptance Criteria

1. Admin can CRUD products with color/size variants
2. Admin can manage categories (terms with taxonomy)
3. Admin can create discount coupons
4. Admin can view/process orders
5. Users can register/login via Sanctum
6. Users can login via Facebook/Google (Socialite)
7. Products display in frontend with language filtering
8. Cart persists across sessions
9. Multi-language content works for all entities
10. Admin panel accessible at `/admin` with proper auth

---

## Current Status

- **Framework:** Laravel 8.54 (stable)
- **Auth:** Jetstream + Sanctum + Socialite configured
- **Admin:** Custom middleware auth system in place
- **Multi-language:** Global scope implemented
- **Shopping:** Shoppingcart package integrated
- **File Browser:** CKFinder configured

---

## Notes

- Vietnamese is primary language throughout the application
- Admin auth is separate from frontend Sanctum auth
- Global `where_language` scope filters all models by current locale
- Color/size variants use polymorphic pivot table `product_color_size`