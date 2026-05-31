# VietnamConnect - System Architecture

## High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        Client                               │
│                    (Browser/Mobile)                          │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                    Laravel 8.54                              │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────────┐  │
│  │   Routes     │  │ Middleware   │  │   Controllers    │  │
│  │  web.php     │  │ Auth_admin   │  │  Frontend/Admin  │  │
│  │  api.php     │  │ Is_admin     │  │                  │  │
│  └──────────────┘  └──────────────┘  └──────────────────┘  │
│         │                 │                    │             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │                    App Layer                         │   │
│  │  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌────────┐  │   │
│  │  │ Models  │  │  Lib    │  │ Helpers │  │Scopes  │  │   │
│  │  │ (27)    │  │Business │  │ View    │  │Language│  │   │
│  │  │         │  │ Logic   │  │ Utils   │  │ Filter │  │   │
│  │  └─────────┘  └─────────┘  └─────────┘  └────────┘  │   │
│  └─────────────────────────────────────────────────────┘   │
│                              │                               │
│  ┌─────────────────────────────────────────────────────┐   │
│  │              Service Layer (Lib Classes)              │   │
│  │  Order_lib │ Product_lib │ Coupon_lib │ Terms_lib   │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                       MySQL Database                         │
│         (Products, Orders, Users, Content, Settings)        │
└─────────────────────────────────────────────────────────────┘
```

---

## Application Layers

### 1. Route Layer (`routes/`)

**web.php** - Main application routes
- `/admin/*` - Admin panel routes (protected by Auth_admin)
- `/language/{lang}` - Language switching
- `/dashboard` - User dashboard (Sanctum protected)
- `/user/donhang` - User order history

**api.php** - API routes
- CKFinder file browser endpoints
- Admin autocomplete search APIs

### 2. Middleware Layer

| Middleware | Purpose | Scope |
|------------|---------|-------|
| `Auth_admin` | Admin authentication | `/admin/*` routes |
| `Is_admin` | Super-admin check | User management |
| `Authenticate` | Frontend auth | Sanctum routes |
| `CustomCKFinderAuth` | File browser auth | CKFinder routes |
| `VerifyCsrfToken` | CSRF protection | All web routes |
| `EncryptCookies` | Cookie encryption | All web routes |

### 3. Controller Layer

**Frontend Controllers** (`app/Http/Controllers/`)
- `PagesController` - Homepage, product listing, product detail
- `CartController` - Cart add/remove/update operations
- `SearchController` - Product search
- `MailerController` - Contact/newsletter emails
- `SocialController` - OAuth callbacks
- `UserController` - User profile, order viewing

**Admin Controllers** (`app/Http/Controllers/admin/`)
- `PageController` - Products, categories, posts, config
- `MemberController` - Team members CRUD
- `PortfolioController` - Portfolio items CRUD
- `Coupons` - Coupon management
- `Donhang` - Order management
- `FaqController` - FAQ entries
- `ContactController` - Contact submissions
- `ReviewController` - Product reviews
- `UserControllerAdmin` - Admin users

### 4. Model Layer (`app/Models/`)

All content models extend `where_language` global scope for automatic locale filtering.

**E-commerce Domain:**
```
Products (Posts)
    ├── Colors (many-to-many via product_color_size)
    ├── Sizes (many-to-many via product_color_size)
    ├── Brand (belongsTo)
    ├── Reviews (hasMany)
    ├── Likes (hasMany)
    └── Terms (many-to-many - categories)
```

**Content Domain:**
```
Posts ──── Terms (many-to-many via terms_posts)
Portfolio
Member
Faq (hasMany Faq_Answer)
Contact
```

### 5. Service Layer (`app/Http/Lib/`)

Business logic separated into library classes:

- **Order_lib** - Order creation, coupon validation, total calculation
- **Product_lib** - Product queries, filtering, sorting
- **Coupon_lib** - Coupon validation, usage tracking
- **Terms_lib** - Taxonomy operations

---

## Data Flow

### Admin Product Creation
```
Admin POST → /admin/product/add
    → PageController@product_add_store
    → Validates input
    → Creates Posts record (lang = current locale)
    → Attaches colors/sizes via product_color_size pivot
    → Redirects to product list
```

### Frontend Product Browsing
```
User GET → /products/{slug}
    → PagesController@product_detail
    → Posts::resolveRouteBinding (without global scope)
    → Loads with('Color', 'Size', 'Review') relations
    → Returns view with product data
```

### Language Switching
```
GET → /language/vi
    → language model lookup by Name
    → App::setLocale($id->id)
    → Session::put('language', $id->id)
    → Redirect to previous page
```

---

## Database Schema

**SQL Dump:** `database/vietnamconnect.sql` (gitignored - not pushed to GitHub)

### Core Tables

**users** - Jetstream/Sanctum auth
- id, name, email, email_verified_at, password, remember_token, current_team_id, profile_photo_path, level (admin), created_at, updated_at

**posts** - Products and blog posts (polymorphic content)
- id, users_id, Post_Title, Post_Name, Post_Status, Post_Thumb, Price, Listed_Price, Sale, View, Short_Post_Content, Post_Content, Post_Sizing, Post_Returns, Post_Shiping, Title, Desription, Keyword, Post_Type, lang, origin_id, brands_id

**terms** - Categories and pages (taxonomy)
- id, Name, Taxonomy (tintuc/page/sanpham), Parent_ID, order, lang, origin_id

**orders** - Customer orders
- id, user_id, Order_Total, Order_Status, Order_Payment, created_at, updated_at

**coupons** - Discount codes
- id, Code, Discount, Type (amount/percent), Min_Total, Max_Use, Used, Expired, lang

### Pivot Tables

- `terms_posts` - Post-category relationships
- `product_color_size` - Product variant inventory (post_id, colors_id, sizes_id, album, soluong, price, price_sale)
- `order_coupons` - Order-coupon usage
- `order_coupons_product` - Coupon applied to specific products

---

## Authentication Architecture

### Frontend Auth (Sanctum + Jetstream)
```
User → /login → Jetstream LoginView
     → Auth::attempt()
     → Sanctum token created
     → API access via Bearer token
```

### Admin Auth (Custom)
```
Admin → /admin/login → PageController@login (GET)
     → Submit → PageController@checklogin (POST)
     → Auth::attempt(['email' => $request->email, 'password' => $request->password, 'level' > 0])
     → Session set, redirect to /admin
```

---

## External Integrations

### Socialite (OAuth)
- Facebook provider configured in `config/services.php`
- Google provider configured
- Callbacks handled by `SocialController`

### PHPMailer
- SMTP configuration in `config/mail.php`
- Used by `MailerController` for contact/newsletter emails

### CKFinder
- File browser for rich text editor
- Custom auth via `CustomCKFinderAuth` middleware
- Endpoints: `/ckfinder/connector`, `/ckfinder/browser`

### Shoppingcart
- Session-based cart storage
- `CartController` manages add/update/remove operations

---

## View Architecture

```
resources/views/
├── index.blade.php         # Main frontend layout
├── admin/                  # Admin panel layouts/views
├── blocks/                 # Reusable components (17 subdirs)
│   ├── header/
│   ├── footer/
│   ├── product-card/
│   └── ...
└── page/                   # Frontend page templates
```

### View Data Flow
- Controllers pass data via `with(['key' => 'value'])` or compact
- Helpers provide view helpers via `FrontEnd.php`
- Admin views use `Define` middleware for global view variables

---

## Session Management

- **Language** - `Session::put('language', $id->id)`
- **Cart** - `Session::put('shopcart', ...)` (Shoppingcart)
- **Coupons** - `Session::get('cart_coupon_coupon')`

---

## Security Architecture

1. **CSRF** - All forms use `@csrf` token
2. **XSS** - Blade `{{ }}` escapes output
3. **SQL Injection** - Eloquent ORM parameter binding
4. **Admin Auth** - Separate auth system with Level check
5. **File Upload** - CKFinder handles uploads (authenticated)

---

## Multi-Language Flow

```
┌─────────────┐     ┌──────────────┐     ┌─────────────────┐
│   Request   │ ──▶ │  Route       │ ──▶ │  Controller     │
│ /language/vi│     │ Language SW │     │ Sets App::Locale│
└─────────────┘     └──────────────┘     └─────────────────┘
                                                │
                                                ▼
                                        ┌─────────────────┐
                                        │ Global Scope    │
                                        │ where_language  │
                                        │ Filters ALL     │
                                        │ queries by lang │
                                        └─────────────────┘
```

---

## Notes

- Language switch triggers `App::setLocale()` + session storage
- Global scope `where_language` auto-applies to all model queries
- Models can opt-out using `withoutGlobalScope()` for admin access
- Admin routes bypass language filtering via route model binding override