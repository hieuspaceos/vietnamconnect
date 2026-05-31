# VietnamConnect - Codebase Summary

## Overview

Laravel 8.54 PHP project for Vietnamese E-commerce/CMS. Contains 27 models, custom admin auth, multi-language support via global scopes, and shopping cart integration.

---

## App Structure

### Http/Controllers

**Frontend Controllers** (`app/Http/Controllers/`):
- `CartController.php` - Shopping cart operations (33KB, large)
- `PagesController.php` - Main frontend page rendering (29KB, large)
- `MailerController.php` - Email sending functionality
- `SearchController.php` - Search functionality
- `SocialController.php` - Social auth callback handling
- `UserController.php` - User dashboard, order history

**Admin Controllers** (`app/Http/Controllers/admin/`):
- `PageController.php` - Products, categories, posts, config CRUD (29KB, large)
- `MemberController.php` - Team member management
- `PortfolioController.php` - Portfolio CRUD
- `Coupons.php` - Coupon management
- `Donhang.php` - Order management
- `FaqController.php` - FAQ CRUD
- `ContactController.php` - Contact submissions
- `ReviewController.php` - Product review management
- `PopupController.php` - Popup management
- `UserControllerAdmin.php` - Admin user management
- `UsesnewsController.php` - Newsletter management

### Middleware (`app/Http/Middleware/`)

| File | Purpose |
|------|---------|
| `Auth_admin.php` | Admin auth (checks Level > 0) |
| `Is_admin.php` | Additional admin verification |
| `Authenticate.php` | Standard Laravel auth |
| `CustomCKFinderAuth.php` | CKFinder file browser auth |
| `Define.php` | Global view variables |

### Models (`app/Models/`)

**E-commerce:**
- `Product.php` (extends Posts) - Products with price, sale
- `Order.php` - Customer orders
- `Coupon.php` - Discount codes
- `Coupon_detail.php` - Coupon usage details
- `Brand.php` - Product brands
- `Color.php` - Color variants
- `Size.php` - Size variants
- `product_color_size.php` - Pivot table for variants
- `ReviewProduct.php` - Product reviews
- `ProductLike.php` - User likes

**Content:**
- `Posts.php` - Blog/news posts with multilingual scope
- `Portfolio.php` - Portfolio items
- `Terms.php` - Taxonomy (categories)
- `terms_posts.php` - Post-category relationship
- `Member.php` - Team members
- `Faq.php`, `Faq_Answer.php` - FAQ system
- `Contact.php` - Contact submissions
- `PopupListBuy.php` - Newsletter popups

**System:**
- `User.php` - Auth users (Jetstream)
- `language.php` - Locale definitions
- `Config.php` - Site config
- `Usernewsletter.php` - Newsletter subscribers
- `order_coupons.php`, `order_coupons_product.php` - Order relations

### Libraries (`app/Http/Lib/`)

- `Order_lib.php` - Order creation, status management (20KB)
- `Product_lib.php` - Product filtering, querying (5KB)
- `Coupon_lib.php` - Coupon validation, usage (2KB)
- `Terms_lib.php` - Taxonomy operations (3KB)

### Helpers (`app/Helpers/`)

- `Helper.php` - General utilities, constants (14KB)
- `FrontEnd.php` - Frontend view helpers (5KB)

### Scopes (`app/Scopes/`)

- `where_language.php` - Global scope filtering by current locale

---

## Routes

**File:** `routes/web.php` (24KB)

### Admin Routes (prefix: `/admin`)
- Protected by `Auth_admin` middleware
- Additional `Is_admin` for user management
- Resource routes: `members`, `portfolio`, `users`
- Nested routes: popup, faq, contact, review, danhmuc, product, baiviet, coupons, donhang, config

### Frontend Routes
- `/dashboard` - Sanctum protected user dashboard
- `/user/donhang` - User order history
- `/language/{lang}` - Language switching
- `/languages/{lang}` - Language switching with redirect

### API Routes (`routes/api.php`)
- `/ckfinder/connector` - CKFinder file browser
- `/ckfinder/browser` - CKFinder browser UI
- Admin API endpoints for autocomplete search

---

## Views (`resources/views/`)

```
views/
├── admin/              - Admin blade templates
├── blocks/             - Reusable blade components (17 dirs)
├── page/               - Frontend page templates
├── index.blade.php     - Main frontend layout
└── vendor/             - Vendor package views
```

---

## Configuration

**Key files in `config/`:**
- `app.php` - Laravel core config
- `auth.php` - Auth guards and providers
- `services.php` - Socialite provider credentials
- `mail.php` - PHPMailer configuration
- `filesystems.php` - CKFinder storage

---

## Database

**SQL Dump:** `database/vietnamconnect.sql` (1.8MB)
- Contains full schema and data for the project
- Located in `database/` directory (gitignored - not pushed to GitHub)
- 27 Eloquent models matching database tables

- All content models use `where_language` global scope
- Products use polymorphic color/size pivot
- Orders have many-to-many coupon relationship
- Terms serve dual purpose (categories + pages)

---

## External Integrations

- **CKFinder** - File browser for rich text editor
- **Facebook/Google OAuth** - Socialite providers
- **PHPMailer** - SMTP email delivery
- **Shoppingcart** - Session-based cart persistence