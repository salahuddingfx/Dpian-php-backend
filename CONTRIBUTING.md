# Contributing to Dpian Alumni Association Backend

Thank you for your interest in contributing! This document provides guidelines and information for contributors.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [Getting Started](#getting-started)
- [Development Setup](#development-setup)
- [Branching Strategy](#branching-strategy)
- [Commit Messages](#commit-messages)
- [Pull Request Process](#pull-request-process)
- [Coding Standards](#coding-standards)
- [Reporting Issues](#reporting-issues)

## Code of Conduct

This project adheres to the [Contributor Covenant Code of Conduct](CODE_OF_CONDUCT.md). By participating, you are expected to uphold this code. Please report unacceptable behavior by opening an issue.

## Getting Started

1. Fork the repository on GitHub
2. Clone your fork locally
3. Set up the development environment (see below)
4. Create a new branch for your feature or fix
5. Make your changes
6. Test your changes
7. Submit a pull request

## Development Setup

### Prerequisites

- PHP 8.2+
- Composer
- MySQL 8.0+
- Git

### Installation

```bash
# Clone your fork
git clone https://github.com/YOUR_USERNAME/Dpian-php-backend.git
cd Dpian-php-backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret

# Configure database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=practon_alumni
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Create storage symlink
php artisan storage:link

# Start development server
php artisan serve --port=8000
```

### Running Tests

```bash
php artisan test
```

## Branching Strategy

We follow a simplified Git flow:

- `main` - Production-ready code
- `develop` - Integration branch for features
- `feature/*` - New features (e.g., `feature/event-recurrence`)
- `fix/*` - Bug fixes (e.g., `fix/auth-token-expiry`)
- `hotfix/*` - Critical production fixes

### Creating a Branch

```bash
# Latest main
git checkout main
git pull origin main

# Create feature branch
git checkout -b feature/your-feature-name
```

## Commit Messages

Follow the [Conventional Commits](https://www.conventionalcommits.org/) specification:

```
<type>(<scope>): <description>

[optional body]

[optional footer(s)]
```

### Types

- `feat` - New feature
- `fix` - Bug fix
- `docs` - Documentation changes
- `style` - Code style changes (formatting, missing semi-colons, etc.)
- `refactor` - Code refactoring
- `test` - Adding or updating tests
- `chore` - Maintenance tasks
- `perf` - Performance improvements

### Examples

```
feat(events): add recurring event support

fix(auth): resolve JWT token refresh issue

docs(api): update member endpoint documentation

refactor(members): extract slug generation to trait

test(blogs): add blog CRUD test coverage
```

## Pull Request Process

1. **Update your fork** before creating a PR:
   ```bash
   git fetch upstream
   git rebase upstream/main
   ```

2. **Ensure your code meets standards:**
   - Follows PSR-12 coding style
   - All tests pass
   - No linting errors
   - New features have tests
   - Bug fixes have regression tests

3. **Write a clear PR description:**
   - Title follows commit message format
   - Description explains WHAT and WHY (not HOW)
   - Reference any related issues (e.g., `Closes #42`)
   - Include screenshots for UI changes

4. **PR Template:**
   ```markdown
   ## Description
   Brief description of changes

   ## Type of Change
   - [ ] Bug fix
   - [ ] New feature
   - [ ] Breaking change
   - [ ] Documentation update

   ## Testing
   - [ ] Unit tests pass
   - [ ] Feature tests pass
   - [ ] Manual testing completed

   ## Checklist
   - [ ] Code follows project style
   - [ ] Self-reviewed code
   - [ ] Comments added for complex logic
   - [ ] Documentation updated
   - [ ] No breaking changes (or documented)
   ```

5. **Review Process:**
   - At least 1 approval required
   - All CI checks must pass
   - Address all review comments
   - Squash commits before merge (if requested)

## Coding Standards

### PHP Style

- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/) coding style
- Use strict types: `declare(strict_types=1);`
- Use type hints and return types
- Use meaningful variable/method names
- Keep methods focused (single responsibility)

### Laravel Conventions

- Use Form Requests for validation
- Use API Resources for response transformation
- Use Eloquent Relationships over raw queries
- Use Route Model Binding where possible
- Use Traits for reusable logic

### API Response Format

All API responses must follow this format:

```json
{
    "success": true,
    "message": "Human readable message",
    "data": { ... },
    "pagination": { ... }  // when applicable
}
```

### File Organization

```
app/
├── Http/
│   ├── Controllers/Api/    # API controllers
│   ├── Middleware/          # Custom middleware
│   └── Traits/             # Reusable traits
├── Models/                 # Eloquent models
├── Services/               # Business logic (if needed)
└── Exceptions/             # Custom exceptions
```

### Database

- Migration filenames use timestamp prefix
- Use JSON columns for bilingual content (en/bn)
- Add proper indexes for query performance
- Foreign keys with appropriate cascade rules
- Always include `created_at` and `updated_at`

## Reporting Issues

### Bug Reports

Use the GitHub Issue template with:

- Clear, descriptive title
- Steps to reproduce
- Expected behavior
- Actual behavior
- Environment details (PHP version, OS, etc.)
- Screenshots if applicable

### Feature Requests

- Describe the problem you're trying to solve
- Explain your proposed solution
- Discuss alternatives considered
- Note any potential impacts

### Security Vulnerabilities

**Do NOT open a public issue for security vulnerabilities.**

Please read [SECURITY.md](SECURITY.md) for responsible disclosure instructions.

## Questions?

- Open a [Discussion](https://github.com/salahuddingfx/Dpian-php-backend/discussions) for general questions
- Check existing issues before creating new ones

---

Thank you for contributing!
