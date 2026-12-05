# Security Policy

## Supported Versions

| Version | Supported |
| :--- | :--- |
| 2.0.x (main) | Yes |

## Security Practices in Ryde India

- All database queries use **PDO prepared statements** with bound parameters.
- Passwords use `password_hash()` / `password_verify()` (legacy MD5 seed accounts are automatically rehashed on first successful login).
- Output is escaped via `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` (`e()` helper).
- `.htaccess` denies public HTTP access to `.sql` dumps, `.env` files, `config.local.php`, and directory listings.
- Live database credentials should be placed in `carrental/includes/config.local.php` (git-ignored) or environment variables—never committed to Git.

## Reporting a Vulnerability

If you discover a security issue, please report it responsibly via email to **mohitmbhatt22@gmail.com** rather than opening a public issue.
