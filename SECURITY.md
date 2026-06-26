# Security Policy

## Reporting a Vulnerability

The DPiAN Alumni Association team takes security seriously. We appreciate your efforts to responsibly disclose any security concerns.

### How to Report

**Please do NOT report security vulnerabilities through public GitHub issues.**

Instead, please report them via email to: **security@dpian-alumni.org**

Include the following information in your report:

- Type of issue (e.g., SQL injection, XSS, CSRF, authentication bypass, etc.)
- Full paths of source file(s) related to the issue
- The location of the affected source code (tag/branch/commit or direct URL)
- Any special configuration required to reproduce the issue
- Step-by-step instructions to reproduce the issue
- Proof-of-concept or exploit code (if possible)
- Impact assessment

### What to Expect

- **Acknowledgment**: We will acknowledge receipt of your vulnerability report within **48 hours**.
- **Assessment**: We will investigate and validate the issue within **5 business days**.
- **Resolution**: We aim to release a fix within **30 days** of confirmation.
- **Disclosure**: We will coordinate with you on the timing of public disclosure.

### Safe Harbor

We consider security research conducted in accordance with this policy to be:

- Authorized under applicable anti-hacking laws
- Exempt from DMCA restrictions on circumventing technological measures
- Conducted in good faith

We will not pursue legal action against researchers who follow this policy.

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 1.x     | :white_check_mark: |
| < 1.0   | :x:                |

## Security Best Practices for Deployment

### Environment Configuration

1. **Never commit `.env` files** to version control
2. Use strong, unique passwords for all database accounts
3. Rotate JWT secrets regularly
4. Use HTTPS in production
5. Set `APP_DEBUG=false` in production

### Server Hardening

1. Keep PHP and all extensions updated
2. Enable firewall rules (restrict access to port 8000)
3. Use fail2ban for brute force protection
4. Disable directory listing
5. Set proper file permissions:
   ```bash
   find . -type f -exec chmod 644 {} \;
   find . -type d -exec chmod 755 {} \;
   chmod -R 775 storage bootstrap/cache
   ```

### Database Security

1. Use a dedicated database user with minimum required privileges
2. Enable SSL connections for MySQL
3. Regular backups with encryption
4. Restrict database access to application server only

### API Security

1. **Rate Limiting**: Applied to all endpoints
2. **CORS**: Configure allowed origins in `config/cors.php`
3. **Input Validation**: All inputs validated via Form Requests
4. **SQL Injection**: Protected by Eloquent ORM parameterized queries
5. **XSS**: JSON responses with proper Content-Type headers
6. **CSRF**: Token-based API authentication (JWT)

### File Upload Security

1. Validate file types server-side
2. Scan uploaded files for malware
3. Store uploads outside web root when possible
4. Use randomized filenames (UUID-based)
5. Set appropriate file size limits

### Authentication

1. JWT tokens with appropriate expiration
2. Password hashing via bcrypt (cost factor 12)
3. Account lockout after failed attempts
4. Secure token storage on client side
5. Token refresh mechanism

## Known Security Considerations

### JSON Column Injection

Our database uses JSON columns for bilingual content. All JSON data is:
- Validated through Form Requests before insertion
- Sanitized through Eloquent model casting
- Never interpolated directly into SQL queries

### File Upload Risks

Files uploaded through the system are:
- Stored in `public/storage/` with UUID filenames
- Type-validated on both client and server
- Size-limited per type (configurable)

### JWT Token Management

- Tokens expire after 24 hours (configurable)
- Refresh tokens available for seamless UX
- Tokens invalidated on password change
- Logout destroys the token server-side

## Contact

For any security-related questions or concerns, contact:

- **Security Team**: security@dpian-alumni.org
- **Project Maintainer**: salahuddingfx

---

Thank you for helping keep the DPiAN Alumni Association platform secure.
