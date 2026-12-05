<div align="center">

# Ryde India — Self-Drive & Chauffeur Car Rental Portal

**Pan-India Car Rental Platform built with PHP 8, MySQL, Bootstrap & Custom Motion UI**

[![Live Website](https://img.shields.io/badge/Live%20Website-rydeindia.gt.tc-e11d48?style=for-the-badge&logo=googlechrome&logoColor=white)](https://rydeindia.gt.tc/)
[![CI Status](https://img.shields.io/github/actions/workflow/status/mohitmanikbhatt/ryde-india/ci.yml?branch=main&style=for-the-badge&label=PHP%20CI)](https://github.com/mohitmanikbhatt/ryde-india/actions)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B%20%2F%208.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License: All Rights Reserved](https://img.shields.io/badge/License-All%20Rights%20Reserved-dc2626?style=for-the-badge)](LICENSE)

[**Explore Live Portal**](https://rydeindia.gt.tc/) &bull; [**Admin Console**](https://rydeindia.gt.tc/admin/) &bull; [**Report a Bug**](.github/ISSUE_TEMPLATE/bug_report.md) &bull; [**Request Feature**](.github/ISSUE_TEMPLATE/feature_request.md)

</div>

---

## Fleet Preview

<table>
  <tr>
    <td align="center" width="25%">
      <img src="carrental/admin/img/vehicleimages/mahindra-thar.jpg" alt="Mahindra Thar LX 4x4" width="100%" /><br/>
      <strong>Mahindra Thar LX 4x4</strong><br/>₹3,999 / day &bull; Goa
    </td>
    <td align="center" width="25%">
      <img src="carrental/admin/img/vehicleimages/tata-nexon-ev.jpg" alt="Tata Nexon EV" width="100%" /><br/>
      <strong>Tata Nexon EV LR</strong><br/>₹2,499 / day &bull; Bengaluru
    </td>
    <td align="center" width="25%">
      <img src="carrental/admin/img/vehicleimages/maruti-swift.jpg" alt="Maruti Swift ZXi+" width="100%" /><br/>
      <strong>Maruti Swift ZXi+</strong><br/>₹1,299 / day &bull; Bengaluru
    </td>
    <td align="center" width="25%">
      <img src="carrental/admin/img/vehicleimages/toyota-fortuner.jpg" alt="Toyota Fortuner Legender" width="100%" /><br/>
      <strong>Fortuner Legender 4x4</strong><br/>₹6,499 / day &bull; Chandigarh
    </td>
  </tr>
</table>

---

## Key Features

- **13 Iconic Indian Cars Across 7 Brands:** Hatchbacks, Sedans, 4x4 SUVs, 7-Seater MPVs, CNG & Electric Vehicles with real Indian INR (`₹`) daily tariffs, mileage, free km allowance, and refundable security deposits.
- **Pan-India City Hubs:** Search and filter across **Bengaluru, Mumbai, Delhi NCR, Hyderabad, Pune, Chennai, Goa, Jaipur, Chandigarh, and Kochi**.
- **Smart Booking & Live INR Fare Calculator:**
  - Choose **Self-Drive** or **Chauffeur-Driven** (`+₹800/day`, `₹0` security deposit).
  - Automatic **10% off** (7–14 days) and **15% off** (15+ days) long-trip discounts.
  - Itemized **5% GST** (`2.5% CGST + 2.5% SGST`), **date-overlap conflict protection**, and upcoming reserved-date hints.
- **0%-Fee Indian Payment Gateway (`payment.php`):**
  - Scannable **Direct UPI QR Code** (`upi://pay`) + GPay/PhonePe/Paytm mobile deep link + **UTR Verification**.
  - Optional **Razorpay Checkout** (Cards / UPI / Netbanking) with server-side `HMAC-SHA256` signature verification.
  - **Pay at Pickup** option & admin verification toggle.
- **Printable GST Tax Invoice (`booking-invoice.php`):** Print/Save-to-PDF invoice with `RYDE-YYYY-XXXX` booking reference, Driving License KYC, CGST/SGST split, and payment transaction reference.
- **Cinematic UI & Motion Engine (`modern-ryde.css` + `ryde-motion.js`):** Scroll progress bar, Ken Burns hero backdrop, 3D tilt fleet cards, brand marquee, animated count-up metrics, and `prefers-reduced-motion` support.
- **Security & Production Hardening:** `password_hash()` / `password_verify()` (with transparent legacy MD5 auto-upgrade), PDO prepared statements, XSS escaping, `.htaccess` file protection & gzip caching, custom `404.php`, and `/health.php` monitoring endpoint.
- **Admin Operations Console (`/admin/`):** Confirmed Revenue (`₹`), Chart.js analytics, reservation & UTR payment verification, fleet & brand CRUD, and dynamic Payment Gateway settings (`admin/payment-settings.php`).

---

## Booking & Payment Architecture

```mermaid
flowchart LR
    A[Customer Selects Car & Dates] --> B{Date Overlap Check}
    B -- Conflict --> C[Show Reserved Dates Error]
    B -- Available --> D[Compute Tariff + Discount + 5% GST]
    D --> E{Payment Choice}
    E -- Online 0% Fee --> F[payment.php: UPI QR / Razorpay]
    F -- UTR Submitted --> G[UPI Verification Pending]
    F -- Razorpay HMAC OK --> H[Paid Online & Confirmed]
    E -- Pay at Pickup --> I[Pending Admin Confirmation]
    G --> J[Admin Verifies in manage-bookings.php]
    J --> H
    H --> K[Printable GST Tax Invoice]
```

---

## Indian Fleet & Tariff Schedule

| Brand | Model | Segment | Fuel & Gearbox | Hub City | Daily Tariff | Deposit |
| :--- | :--- | :--- | :--- | :--- | ---: | ---: |
| Maruti Suzuki | Swift ZXi+ AMT | Hatchback | Petrol / AMT | Bengaluru | ₹1,299 | ₹2,500 |
| Maruti Suzuki | Baleno Alpha CVT | Hatchback | Petrol / Automatic | Mumbai | ₹1,499 | ₹3,000 |
| Hyundai | i20 N Line N8 DCT | Hatchback | Petrol / DCT | Chennai | ₹1,799 | ₹3,000 |
| Maruti Suzuki | Ertiga ZXi+ Hybrid | MPV (7-Seat) | CNG / Manual | Delhi NCR | ₹2,199 | ₹3,500 |
| Tata Motors | Nexon EV Empowered+ | Electric | Electric / Auto | Bengaluru | ₹2,499 | ₹4,000 |
| Hyundai | Creta SX(O) IVT | SUV | Petrol / CVT | Hyderabad | ₹2,599 | ₹4,000 |
| Honda | City ZX e:HEV | Sedan | Petrol / e-CVT | Mumbai | ₹2,699 | ₹4,000 |
| Kia | Seltos GTX+ Tech | SUV | Diesel / Auto | Jaipur | ₹2,799 | ₹4,500 |
| Tata Motors | Harrier Fearless+ | SUV | Diesel / Auto | Pune | ₹3,499 | ₹5,000 |
| Mahindra | Thar LX 4x4 Hard Top | 4x4 SUV | Diesel / Auto | Goa | ₹3,999 | ₹6,000 |
| Mahindra | XUV700 AX7L AWD | SUV (7-Seat) | Diesel / Auto | Delhi NCR | ₹4,299 | ₹6,000 |
| Toyota | Innova Hycross ZX(O) | MPV (7-Seat) | Petrol / e-CVT | Bengaluru | ₹4,499 | ₹6,000 |
| Toyota | Fortuner Legender 4x4 | SUV (7-Seat) | Diesel / Auto | Chandigarh | ₹6,499 | ₹10,000 |

---

## Project Structure

```text
Ryde/
├── .github/                  # GitHub Actions CI + Issue & PR templates
├── carrental/                # Web application document root
│   ├── admin/                # Admin operations console & fleet images
│   ├── assets/               # CSS (modern-ryde.css), JS (ryde-motion.js), fonts
│   ├── includes/             # Config (env + SSL + local), helpers, header/footer
│   ├── sqlfile/carrental.sql # Full UTF-8mb4 schema + Indian fleet seed
│   ├── index.php             # Hero, marquee, interactive Indian fleet showcase
│   ├── car-listing.php       # Unified fleet browser & multi-filter sidebar
│   ├── vehical-details.php   # Live fare calculator, reserved dates, booking form
│   ├── payment.php           # 0%-fee UPI QR & Razorpay Checkout
│   ├── booking-invoice.php   # Print-ready GST Tax Invoice
│   ├── health.php            # JSON health & DB readiness endpoint
│   └── .htaccess             # Security headers, file protection, gzip, caching
├── Dockerfile                # PHP 8.2 + Apache container (dynamic $PORT)
├── railway.toml              # Railway deployment blueprint
├── render.yaml               # Render Docker + MySQL Blueprint
├── CHANGELOG.md              # Release history
├── CONTRIBUTING.md           # Contribution guidelines
├── SECURITY.md               # Security & vulnerability reporting policy
└── LICENSE                   # MIT License
```

---

## Local Setup (XAMPP)

1. Start **Apache** and **MySQL** in **XAMPP Control Panel**.
2. Open `http://localhost/phpmyadmin`, create database **`carrental`**, and import `carrental/sqlfile/carrental.sql` *(or let `ensureRydeSchema()` auto-seed an empty database on first visit)*.
3. Run PHP's built-in server from the project directory:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000 -t D:\Ryde\carrental
   ```
4. Visit **`http://localhost:8000/`** and **`http://localhost:8000/admin/`**.

### Demo Credentials
- **Customer Portal:** `test@gmail.com` / `Test@12345`
- **Admin Console (`/admin/`):** `admin` / `Test@12345` *(change immediately on live deployments)*

---

## Cloud & Shared Hosting Deployment

- **InfinityFree / cPanel:** Upload `carrental/` into `htdocs/`, import `carrental.sql`, and add `includes/config.local.php` with your host credentials.
- **Docker / Railway / Render:** Uses [Dockerfile](Dockerfile), [railway.toml](railway.toml), and [render.yaml](render.yaml) with `MYSQL_URL` / `DB_*` env variables, `DB_SSL=true`, `/health.php`, and automatic first-boot schema seeding.

---

## Author & License

Created and maintained by **Mohit Manik Bhatt**  
- GitHub: [@mohitmanikbhatt](https://github.com/mohitmanikbhatt)
- LinkedIn: [linkedin.com/in/mohitmanikbhatt](https://www.linkedin.com/in/mohitmanikbhatt)
- Email: `mohitmbhatt22@gmail.com`

**&copy; 2026 Mohit Manik Bhatt. All Rights Reserved.**  
This repository is published strictly for **public viewing and portfolio/recruiter evaluation**. No permission is granted to copy, modify, redistribute, deploy, or reuse this code or its assets without written permission from the author. See [LICENSE](LICENSE).
