# VietnamConnect - Code Standards

## Laravel Conventions

### Naming Conventions

| Element | Convention | Example |
|---------|------------|---------|
| Models | PascalCase | `Product`, `OrderDetail` |
| Controllers | PascalCase | `CartController`, `PageController` |
| Tables | snake_case | `product_color_size` |
| Columns | snake_case | `post_title`, `created_at` |
| Variables | camelCase | `$productList`, `$cartItems` |
| Methods | camelCase | `getProducts()`, `calculateTotal()` |
| Middleware | PascalCase | `Auth_admin`, `Is_admin` |
| Scopes | camelCase | `orderByFilter()`, `limitFilter()` |

### PHP/Laravel Standards

- Use strict typing where possible (`declare(strict_types=1)`)
- Laravel 8.54 follows PSR-12 coding standard
- PHP 7.3+ compatibility (no typed properties required)

---

## File Organization

### Controllers
- Frontend: `app/Http/Controllers/{Name}Controller.php`
- Admin: `app/Http/Controllers/admin/{Name}Controller.php`
- Keep controllers focused, delegate business logic to Lib classes

### Models
- Location: `app/Models/`
- One model per file, filename matches class name
- Use `HasFactory` trait for testing
- Apply global scopes in `booted()` method

### Libraries
- Location: `app/Http/Lib/`
- Business logic separated from controllers
- Static methods allowed for utility operations

### Helpers
- Location: `app/Helpers/`
- `Helper.php` autoloaded via composer
- `FrontEnd.php` for view-specific utilities

---

## Eloquent Patterns

### Model Structure

```php
class ModelName extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_one',
        'field_two',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relationships
    public function relation()
    {
        return $this->hasMany(Model::class);
    }

    // Local scopes (camelCase)
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
```

### Global Scopes

Apply in `booted()` method:

```php
protected static function booted()
{
    static::addGlobalScope(new WhereLanguageScope());
}
```

### Route Model Binding

Override for custom scope handling:

```php
public function resolveRouteBinding($value, $field = null)
{
    return $this->withoutGlobalScope(\App\Scopes\where_language::class)
                ->where($field ?? $this->getRouteKeyName(), $value)
                ->first();
}
```

---

## Middleware Standards

### Custom Admin Middleware

```php
class Auth_admin
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->Level > 0) {
            return $next($request);
        }
        return redirect()->route('login_admin');
    }
}
```

- Always handle both authenticated and unauthenticated cases
- Return appropriate redirect for each case

---

## Route Definitions

### Admin Routes Pattern

```php
Route::prefix('admin')->group(function () {
    Route::middleware(Auth_admin::class)->group(function () {
        // Routes requiring auth
        Route::resource('members', MemberController::class);

        // Additional admin-only routes
        Route::middleware(Is_admin::class)->group(function () {
            Route::resource('users', UserControllerAdmin::class);
        });
    });

    // Public admin routes (login)
    Route::get('login', [PageController::class, 'login'])->name('login_admin');
    Route::post('checklogin', [PageController::class, 'checklogin']);
});
```

### Route Naming

- Use `->name('route.name')` for all routes
- Admin routes: `danhmuc_list`, `sanpham`, `donhang`
- Frontend routes: `home`, `dashboard`, `donhang.show`

---

## View Standards

### Blade Templates

- Use `resources/views/layouts/` for master layouts
- Components in `resources/views/blocks/`
- Admin views in `resources/views/admin/`

### Template Best Practices

```blade
{{-- Use component for reusable sections --}}
<x-blocks.header />

{{-- Use $loop in foreach --}}
@foreach($items as $item)
    <div class="{{ $loop->first ? 'first' : '' }}">
        {{ $item->name }}
    </div>
@endforeach

{{-- Use @auth/@guest --}}
@auth
    <p>Welcome, {{ auth()->user()->name }}</p>
@endauth
```

---

## Database Migrations

- Filename: `YYYY_MM_DD_description.sql` or Laravel migration classes
- Use foreign keys for relations
- Index frequently queried columns

### Pivot Tables

Naming: `singular_singular` alphabetically
- `product_color_size.php`
- `order_coupons.php`

---

## Form Handling

- Use `csrf` token on all POST forms: `@csrf`
- Use `method_field('DELETE')` for delete actions
- Validate with `Request` classes or inline validation
- Use `old('field')` for form repopulation

---

## Auth Implementation

### Frontend (Sanctum + Jetstream)

```php
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
});
```

### Admin (Custom)

- Uses standard `Auth` facade
- Checks `Auth::check()` + `Auth::user()->Level > 0`
- Separate login page `/admin/login`

---

## Multi-Language Implementation

### Model Setup

```php
// language model stores locale records
class language extends Model
{
    protected $fillable = ['Name', 'Image', 'Default'];
}
```

### Global Scope

```php
// where_language scope filters all queries by current locale
class where_language implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $builder->where("lang", App::currentLocale());
    }
}
```

### Switching Locale

```php
Route::get('language/{lang}', function ($lang) {
    $id = language::where("Name", $lang)->first();
    App::setLocale($id->id);
    Session::put('language', $id->id);
    return redirect()->back();
});
```

---

## Error Handling

- Use `try-catch` for operations that may fail
- Log errors via `Log::error()`
- Return user-friendly messages
- Use `abort(404)` for not found resources

---

## Testing

- Use `phpunit.xml` configuration
- Factories in `database/factories/`
- Feature tests in `tests/Feature/`
- Unit tests in `tests/Unit/`

---

## Security

- Never expose API keys in code
- Use `.env` for sensitive configuration
- Validate all user input
- Use Laravel's built-in CSRF protection
- Sanitize rich text content (CKEditor output)

---

## Notes

- Large files (CartController, PagesController, PageController) may need refactoring
- Consider extracting methods to Lib classes for reusability
- Admin auth is separate from Sanctum frontend auth
- Vietnamese content throughout - maintain UTF-8 encoding