# ChatRoll Backend API

Laravel 11 backend API for ChatRoll application.

## Setup

1. Install dependencies:
```bash
composer install
```

2. Copy environment file:
```bash
cp .env.example .env
```

3. Generate application key:
```bash
php artisan key:generate
```

4. Configure database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chatroll
DB_USERNAME=root
DB_PASSWORD=
```

5. Run migrations:
```bash
php artisan migrate
```

6. Start the server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - Login with email/password
- `POST /api/login/facebook` - Login with Facebook
- `POST /api/login/google` - Login with Google
- `POST /api/login/phone` - Login with phone number
- `POST /api/logout` - Logout (requires auth)

### User Preferences
- `POST /api/user/gender` - Set user gender
- `POST /api/user/mode` - Set chat mode preference
- `POST /api/user/country` - Set country
- `POST /api/user/interests` - Set interests
- `GET /api/user/profile` - Get user profile

### Matching
- `POST /api/match/find` - Find a match
- `POST /api/match/disconnect` - Disconnect from current match

### Premium
- `GET /api/premium/plans` - Get premium plans
- `POST /api/premium/subscribe` - Subscribe to premium
- `GET /api/premium/status` - Get premium status

## Authentication

All protected routes require a Bearer token in the Authorization header:
```
Authorization: Bearer {token}
```

