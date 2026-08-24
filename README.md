# URL Shortener

A simple URL shortener API built with Laravel, Docker, MySQL, and Redis.

## Features

- User registration and authentication (Sanctum)
- Create short URLs
- Redirect to original URLs
- Track click analytics
- Redis caching for fast lookups

## Requirements

- Docker Desktop
- Git

## Installation

1. Clone the repository:
```bash
git clone https://github.com/your-username/url-shortener.git
cd url-shortener
```

2. Start Docker:
```bash
docker-compose up -d
```

3. Install dependencies:
```bash
docker-compose exec app composer install
```

4. Run migrations:
```bash
docker-compose exec app php artisan migrate
```

5. Generate application key:
```bash
docker-compose exec app php artisan key:generate
```

## Usage

The API will be available at `http://localhost:8000`

### API Endpoints

**Public:**
- `POST /api/register` - Create account
- `POST /api/login` - Login
- `GET /{shortCode}` - Redirect to original URL

**Authenticated:**
- `POST /api/logout` - Logout
- `GET /api/urls` - List your URLs
- `POST /api/urls` - Create short URL
- `GET /api/urls/{id}` - Get URL details
- `DELETE /api/urls/{id}` - Delete URL
- `GET /api/stats/{shortCode}` - Get URL stats

### Example with curl

**Register:**
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John","email":"john@example.com","password":"password","password_confirmation":"password"}'
```

**Login:**
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password"}'
```

**Create short URL (with token):**
```bash
curl -X POST http://localhost:8000/api/urls \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"original_url":"https://example.com"}'
```

## Docker Services

- **app** - PHP 8.3 FPM
- **nginx** - Web server
- **mysql** - Database
- **redis** - Cache and sessions

## License

MIT
