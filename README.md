# Laravel ProFashion API

A modern Laravel API project running inside Docker with:

- PHP-FPM, Nginx, MySQL containers
- Easy CLI via Makefile
- API documentation with Swagger (l5-swagger)
- PHPUnit testing setup

---

## 🚀 Quick Start

### Prerequisites

- Docker & Docker Compose installed
- Make (for using Makefile commands)

### Setup & Run

```bash
# Build containers (without cache)
make build

# Start containers (in detached mode)
make start

# Install PHP dependencies
make composer-install

# Generate application key
make keygen

# Run migrations and seed database
make migrate
make seed

# Alternatively, run full setup in one go:
make setup
```

### Swagger documentation

http://localhost/api/documentation

### Tests
#### To run tests execute:

```
make test
```
