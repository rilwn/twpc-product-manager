# ProductManager

A simple Laravel web application for managing products with role-based access control. Users manage their own products; admins manage users and all products.

---

## Tech Stack

- **Laravel 12**
- **MySQL 8.0**
- **Nginx + PHP-FPM 8.2** (Alpine-based Docker)
- **Tailwind CSS**
- **PHPUnit**

---

## Architecture
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/         # AdminUserController, AdminProductController
│   │   ├── Auth/          # LoginController, RegisterController
│   │   └── User/          # ProductController (user-scoped)
│   ├── Middleware/
│   │   ├── EnsureUserIsAdmin.php
│   │   └── EnsureUserIsNotBlocked.php
│   └── Requests/          # Form Requests per domain
├── Models/                # User, Product
├── Policies/              # ProductPolicy
├── Providers/
│   └── AppServiceProvider.php  # Service container bindings
├── Repositories/
│   ├── Contracts/         # Interfaces
│   ├── ProductRepository.php
│   └── UserRepository.php
└── Services/
    ├── Contracts/         # Interfaces
    ├── ProductService.php
    └── UserService.php
```

### Design Patterns

| Pattern | Where |
|---|---|
| **Repository Pattern** | Abstracts all DB queries behind interfaces |
| **Service Layer** | Business logic decoupled from controllers |
| **Service Container** | `AppServiceProvider` binds interfaces → concretes |
| **Policy Authorization** | `ProductPolicy` with admin bypass via `before()` |
| **Form Request Validation** | Dedicated request classes per action |
| **Middleware Guards** | `admin`, `not.blocked` route middleware aliases |

---

## Quick Start with Docker

### Prerequisites
- Docker & Docker Compose

### 1. Clone the repository
```bash
git clone git@github.com:rilwn/twpc-product-manager.git twpc-product-manager
cd twpc-product-manager
```

### 2. Start the containers
```bash
docker compose up -d --build
```

> Migrations and seeders run automatically on startup.

### 3. Open the app
```
http://localhost:8080
```
> Note: An internet connection is required because Tailwind CSS is loaded via CDN.

---

## Super Admin Credentials
```
Email:    admin@example.com
Password: password
```

### Demo Users
```
alice@example.com   / password
bob@example.com     / password
charlie@example.com / password
```

---

## Running Tests
```bash
# Locally
php artisan test

# Inside Docker
docker exec laravel_app php artisan test
```

---

## Docker Services

| Service | Container | Port |
|---|---|---|
| PHP-FPM 8.2 | `laravel_app` | internal |
| Nginx | `laravel_nginx` | `8080:80` |
| MySQL 8.0 | `laravel_db` | `3306:3306` |

### Useful Commands
```bash
# View logs
docker compose logs -f

# Run artisan commands
docker exec laravel_app php artisan <command>

# Fresh migration + seed
docker exec laravel_app php artisan migrate:fresh --seed
```

---

## Authorization Model

- **Guests** - can only access login and register
- **Blocked users** - forcefully logged out on every request
- **Users** - can only manage their own products
- **Admins** - full access to all users and products
