# Production-Ready Laravel Backend Template

A strictly opinionated, scalable, and reusable Laravel backend template designed for real-world applications.

## 🚀 Features

- **Laravel 11 / PHP 8.2+**
- **Strict Architecture**: Controller -> Service -> Repository Pattern.
- **API First**: Versioned routes (`/api/v1`), standardized JSON responses.
- **Authentication**: Laravel Sanctum pre-configured.
- **Authorization**: Policies & Spatie Permissions (ready to use).
- **Code Quality**: PHPStan (Level 5) & Laravel Pint.
- **Error Handling**: Centralized exception handling with consistent JSON output.

## 📂 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/       # Versioned Controllers
│   │   └── BaseController.php  # Base class with API helpers
│   ├── Requests/         # Form Requests for validation
│   └── Resources/        # JSON Resources (optional)
├── Models/               # Eloquent Models (No business logic)
├── Repositories/         # Database Access Layer
│   ├── BaseRepository.php
│   └── ArticleRepository.php
├── Services/             # Business Logic Layer
│   ├── BaseService.php
│   └── ArticleService.php
└── Traits/
    └── ApiResponse.php   # Standardized JSON response helpers
```

## 🛠️ Usage Guide

### 1. Create a Model & Migration
```bash
php artisan make:model Product -m -f
```

### 2. Create a Repository
Extend `App\Repositories\BaseRepository`.
```php
class ProductRepository extends BaseRepository {
    public function __construct(Product $model) {
        parent::__construct($model);
    }
}
```

### 3. Create a Service
Extend `App\Services\BaseService`. Inject the Repository.
```php
class ProductService extends BaseService {
    public function __construct(ProductRepository $repo) {
        $this->repository = $repo;
    }
}
```

### 4. Create a Controller
Extend `App\Http\Controllers\BaseController`. Inject the Service.
```php
class ProductController extends BaseController {
    public function index() {
        return $this->successResponse($this->service->all());
    }
}
```

## 🧪 Testing & Quality

Run static analysis:
```bash
./vendor/bin/phpstan analyse
```

Run code formatting:
```bash
./vendor/bin/pint
```

Run tests:
```bash
php artisan test
```
