<p align="center">
    <h1 align="center">🎓 DPiAN Alumni Association</h1>
    <p align="center">Laravel PHP Backend for Alumni Association Management Platform</p>
</p>

<p align="center">
    <a href="https://github.com/salahuddingfx/Dpian-php-backend/blob/main/LICENSE"><img src="https://img.shields.io/badge/license-MIT-blue.svg" alt="License"></a>
    <a href="#"><img src="https://img.shields.io/badge/php-8.2+-purple.svg" alt="PHP Version"></a>
    <a href="#"><img src="https://img.shields.io/badge/laravel-13.x-red.svg" alt="Laravel Version"></a>
    <a href="#"><img src="https://img.shields.io/badge/mysql-8.0+-orange.svg" alt="MySQL Version"></a>
    <a href="https://github.com/salahuddingfx/Dpian-php-backend/stargazers"><img src="https://img.shields.io/github/stars/salahuddingfx/Dpian-php-backend.svg" alt="Stars"></a>
    <a href="https://github.com/salahuddingfx/Dpian-php-backend/network/members"><img src="https://img.shields.io/github/forks/salahuddingfx/Dpian-php-backend.svg" alt="Forks"></a>
</p>

---

## Overview

A complete RESTful API backend for the **DPiAN Alumni Association** platform, built with Laravel and MySQL. This backend serves as a **fallback** system — when the primary Node.js/MongoDB backend is unavailable, the frontend seamlessly switches to this PHP/MySQL backend.

### Key Highlights

- **Same API contract** as the Node.js backend — drop-in replacement
- **Bilingual support** (Bengali/English) via JSON columns
- **JWT authentication** with role-based access control
- **Organized file storage** with type-wise folder structure
- **Audit logging** with SHA-256 hash chain integrity

---

## Tech Stack

| Component | Technology |
|-----------|-----------|
| Framework | Laravel 13 |
| Language | PHP 8.2+ |
| Database | MySQL 8.0+ |
| Authentication | JWT (tymon/jwt-auth) |
| File Storage | Local filesystem (`public/storage/`) |
| API Style | RESTful JSON |

---

## Features

### Authentication & Authorization
- User registration and login
- JWT token-based authentication
- Role-based access control (superadmin, admin, moderator, member, user)
- Password hashing with bcrypt
- Token refresh mechanism

### Member Management
- Full CRUD operations for alumni profiles
- Bilingual name, designation, location fields
- Batch and section filtering
- Slug-based member URLs
- Member verification workflow
- Profile photo management

### Events
- Create, update, delete events
- Bengali/English event details
- Event registration system
- Seating arrangement management
- Featured events
- Upcoming/past event filtering

### Content Management
- **Notices**: Announcements with priority levels
- **Blogs**: Articles with rich content, author info, comments
- **Gallery**: Image gallery with albums
- **Committees**: Committee member management

### Other Features
- Partner/sponsor management
- Donation tracking and statistics
- General settings management
- Contact form handling
- File upload with organized storage
- Comprehensive audit logging

---

## Project Structure

```
server-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/    # 13 API controllers
│   │   ├── Middleware/          # JWT auth, role-based access
│   │   └── Traits/             # FileUploadTrait
│   ├── Models/                 # 14 Eloquent models
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/             # 16 migration files
│   └── seeders/                # Sample data seeder
├── public/
│   └── storage/                # Organized file uploads
│       ├── users/
│       ├── members/
│       ├── members/banners/
│       ├── events/
│       ├── events/registrations/
│       ├── blogs/
│       ├── gallery/
│       ├── committees/
│       ├── committees/banners/
│       ├── partners/
│       ├── notices/
│       └── settings/
├── resources/
├── routes/
│   └── api.php                 # All API routes
├── storage/
├── tests/
├── .env.example
├── composer.json
├── LICENSE
├── CONTRIBUTING.md
├── CODE_OF_CONDUCT.md
└── SECURITY.md
```

---

## Database Schema

### Tables (14)

| Table | Description |
|-------|-------------|
| `users` | User accounts with roles |
| `members` | Alumni member profiles |
| `events` | Event listings |
| `event_registrations` | Event registration records |
| `event_seatings` | Seating arrangements |
| `notices` | Announcements |
| `blogs` | Blog posts and articles |
| `galleries` | Gallery images |
| `committees` | Committee member info |
| `donations` | Donation records |
| `payments` | Payment transactions |
| `partners` | Partner/sponsor profiles |
| `settings` | Application settings |
| `audit_logs` | System audit trail |

---

## API Endpoints

### Authentication
```
POST   /api/v1/auth/register          - Register new user
POST   /api/v1/auth/login             - Login
POST   /api/v1/auth/logout            - Logout (requires auth)
GET    /api/v1/auth/me                - Get current user (requires auth)
PUT    /api/v1/auth/me                - Update current user (requires auth)
PUT    /api/v1/auth/change-password   - Change password (requires auth)
```

### Users (Admin)
```
GET    /api/v1/users                  - List all users (admin)
```

### Members
```
GET    /api/v1/members                - List members (public)
GET    /api/v1/members/{slug}         - Get member by slug (public)
GET    /api/v1/members/my/profile     - Get own profile (auth)
PUT    /api/v1/members/my/profile     - Update own profile (auth)
POST   /api/v1/members/admin/create   - Create member (admin)
PUT    /api/v1/members/admin/{id}/edit - Update member (admin)
DELETE /api/v1/members/admin/{id}/delete - Delete member (admin)
PUT    /api/v1/members/admin/{id}/verify - Verify member (admin)
```

### Events
```
GET    /api/v1/events                 - List events (public)
POST   /api/v1/events                 - Create event (auth)
GET    /api/v1/events/{id}            - Get event details (public)
PUT    /api/v1/events/{id}            - Update event (auth)
DELETE /api/v1/events/{id}            - Delete event (auth)
GET    /api/v1/events/{id}/registrations - List registrations (auth)
POST   /api/v1/events/{id}/registration/register - Register for event (auth)
```

### Notices
```
GET    /api/v1/notices                - List notices (public)
POST   /api/v1/notices                - Create notice (admin)
GET    /api/v1/notices/{id}           - Get notice details (public)
PUT    /api/v1/notices/{id}           - Update notice (admin)
DELETE /api/v1/notices/{id}           - Delete notice (admin)
```

### Blogs
```
GET    /api/v1/blogs                  - List blogs (public)
POST   /api/v1/blogs                  - Create blog (auth)
GET    /api/v1/blogs/{slug}           - Get blog by slug (public)
PUT    /api/v1/blogs/{id}             - Update blog (auth)
DELETE /api/v1/blogs/{id}             - Delete blog (auth)
```

### Gallery
```
GET    /api/v1/gallery                - List gallery images (public)
POST   /api/v1/gallery                - Upload image (auth)
DELETE /api/v1/gallery/{id}           - Delete image (auth)
```

### Committees
```
GET    /api/v1/committees             - List committees (public)
POST   /api/v1/committees             - Create committee (admin)
GET    /api/v1/committees/{slug}      - Get committee by slug (public)
PUT    /api/v1/committees/{id}        - Update committee (admin)
DELETE /api/v1/committees/{id}        - Delete committee (admin)
```

### Partners
```
GET    /api/v1/partners               - List partners (public)
POST   /api/v1/partners               - Create partner (admin)
PUT    /api/v1/partners/{id}          - Update partner (admin)
DELETE /api/v1/partners/{id}          - Delete partner (admin)
```

### Donations
```
GET    /api/v1/donations/stats         - Get donation statistics (public)
POST   /api/v1/donations/checkout      - Create donation (auth)
```

### Settings
```
GET    /api/v1/settings/{key}         - Get settings (public)
PUT    /api/v1/settings/{key}         - Update settings (admin)
```

### Contact
```
POST   /api/v1/contact                - Send contact message (public)
```

---

## Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js (optional, for frontend)

### Installation

```bash
# Clone repository
git clone https://github.com/salahuddingfx/Dpian-php-backend.git
cd Dpian-php-backend

# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=practon_alumni
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations and seed
php artisan migrate --seed

# Create storage symlink
php artisan storage:link

# Start development server
php artisan serve --host=127.0.0.1 --port=8000
```

### Default Credentials

| Field | Value |
|-------|-------|
| Email | admin@practonalumni.org |
| Password | password |
| Role | superadmin |

### Testing the API

```bash
# Health check
curl http://127.0.0.1:8000/api/health

# Login
curl -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"identifier":"admin@practonalumni.org","password":"password"}'

# Get members
curl http://127.0.0.1:8000/api/v1/members

# Get events
curl http://127.0.0.1:8000/api/v1/events
```

---

## File Upload Storage

Files are organized in `public/storage/` with type-wise subfolders:

```
public/storage/
├── users/                    # User profile photos
├── members/                  # Member profile photos
├── members/banners/          # Member banner photos
├── events/                   # Event banners
├── events/registrations/     # Registration user images
├── blogs/                    # Blog thumbnails
├── gallery/                  # Gallery images
├── committees/               # Committee member photos
├── committees/banners/       # Committee banner photos
├── partners/                 # Partner logos
├── notices/                  # Notice file attachments
└── settings/                 # Settings media
```

All uploaded files use UUID-based filenames to prevent conflicts and ensure security.

---

## Bilingual Support

All user-facing content supports Bengali and English via JSON columns:

```json
{
    "name": {
        "en": "Rafiqul Islam",
        "bn": "রফিকুল ইসলাম"
    },
    "title": {
        "en": "President",
        "bn": "সভাপতি"
    }
}
```

---

## Frontend Integration

### Auto-Failover Configuration

The frontend can be configured to automatically fall back to this Laravel backend when the Node.js backend is unavailable:

```javascript
// src/config/api.js
const NODEJS_API = 'http://localhost:3001';
const LARAVEL_API = 'http://localhost:8000';

async function checkHealth(url) {
    try {
        const res = await fetch(`${url}/api/health`);
        return res.ok;
    } catch {
        return false;
    }
}

export async function getApiUrl() {
    if (await checkHealth(NODEJS_API)) return NODEJS_API;
    if (await checkHealth(LARAVEL_API)) return LARAVEL_API;
    throw new Error('No backend available');
}
```

---

## Configuration

### Key Environment Variables

```env
# Application
APP_NAME="DPiAN Alumni"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=practon_alumni
DB_USERNAME=your_username
DB_PASSWORD=your_password

# JWT
JWT_SECRET=your-secret-key-here
JWT_TTL=1440

# Storage
FILESYSTEM_DISK=public

# Mail (Brevo SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
```

---

## Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

---

## Deployment

### Production Checklist

- [ ] Set `APP_DEBUG=false`
- [ ] Configure proper database credentials
- [ ] Set up SSL/HTTPS
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Set proper file permissions on `storage/` and `bootstrap/cache/`
- [ ] Configure web server (Nginx/Apache)
- [ ] Set up queue workers (if using jobs)
- [ ] Configure backup strategy

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name api.yourdomain.com;
    root /var/www/Dpian-php-backend/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realroot$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## Contributing

We welcome contributions! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'feat: add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## Security

If you discover any security vulnerabilities, please follow the instructions in [SECURITY.md](SECURITY.md).

**Do NOT open public issues for security vulnerabilities.**

---

## Code of Conduct

Please read our [Code of Conduct](CODE_OF_CONDUCT.md) before participating in this project.

---

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## Acknowledgments

- [Laravel](https://laravel.com/) - The PHP Framework for Web Artisans
- [tymon/jwt-auth](https://github.com/tymondesigns/jwt-auth) - JSON Web Token Authentication for Laravel
- [DPiAN Alumni Association](https://github.com/salahuddingfx) - Project Sponsor

---

<p align="center">
    Made with ❤️ for DPiAN Alumni Association
</p>
