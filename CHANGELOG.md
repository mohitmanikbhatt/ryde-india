# Changelog

All notable changes to **Ryde India** are documented in this file.

## [2.0.0] — 2026-12-05

### Added
- **Indian Car Fleet & INR (`₹`) Pricing:** Added 13 Indian cars across 7 brands (Maruti Suzuki, Tata Motors, Mahindra, Hyundai, Toyota, Kia, Honda) with Indian Rupee formatting (`formatINR()`), mileage, segment, transmission, city hub, free km/day, and security deposits.
- **0%-Fee UPI QR & Razorpay Payment Gateway (`payment.php`):** Added scannable NPCI `upi://pay` QR codes, mobile UPI deep links, 12-digit UTR submission, optional Razorpay Checkout with `HMAC-SHA256` signature verification, and `admin/payment-settings.php`.
- **Live Fare Calculator & Overlap Protection (`vehical-details.php`):** Added automatic 7-day (10% off) and 15-day (15% off) discounts, Self-Drive vs. Chauffeur-Driven fare calculation, 5% GST breakdown, reserved-date display, and server-side overlap checks.
- **Printable GST Tax Invoice (`booking-invoice.php`):** Added print/PDF-ready invoice with CGST/SGST (`2.5% + 2.5%`) split, KYC DL details, and payment transaction reference.
- **Masterpiece Motion UI (`modern-ryde.css`, `ryde-motion.js`):** Added scroll progress indicator, Ken Burns hero backdrop, 3D tilt fleet cards, infinite partner marquee, IntersectionObserver staggered reveals, count-up KPIs, and `prefers-reduced-motion` support.
- **Cloud & DevOps Readiness:** Added `Dockerfile`, `render.yaml`, `railway.toml`, `/health.php`, one-time auto-seeding in `ensureRydeSchema()`, `.htaccess` security/gzip/caching, custom `404.php`, and GitHub Actions CI.

### Fixed & Hardened
- Fixed invalid SQL delete syntax in `admin/manage-vehicles.php`.
- Fixed admin login redirect (`admin/index.php`), profile `Country` field bug (`profile.php`), broken HTML tag (`update-password.php`), swapped email/phone links (`contact-us.php`), and mismatched checkbox bindings (`admin/edit-vehicle.php`).
- Upgraded authentication to `password_hash()` / `password_verify()` with transparent legacy MD5 auto-upgrade on login.
