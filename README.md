# Ryde India — Self-Drive & Chauffeur Car Rental Portal

A modern, responsive Indian car rental web application built with **PHP (PDO)**, **MySQL**, **Bootstrap 3**, and a custom **CSS3 + Vanilla JS** motion system. Designed for transparent **INR (`₹`)** billing, city-hub filtering across India, live fare & GST calculation, printable GST tax invoices, and an analytics-backed Admin Console.

> **Author:** Mohit Manik Bhatt  
> **License:** [MIT License](LICENSE)

---

## Key Features

- **Curated Indian Car Fleet (13 Vehicles, 7 Brands):**
  - Hatchbacks, Sedans, 4x4 SUVs, 7-Seater MPVs, CNG, and Electric Vehicles (**Maruti Suzuki, Tata Motors, Mahindra, Hyundai, Toyota, Kia, Honda**).
  - Transparent Indian pricing from **₹1,299/day** to **₹6,499/day**.
- **Pan-India City Hubs:**
  - Filter cars across **Bengaluru, Mumbai, Delhi NCR, Hyderabad, Pune, Chennai, Goa, Jaipur, Chandigarh, and Kochi**.
- **Smart Booking & Live INR Fare Calculator:**
  - Self-Drive & Chauffeur-Driven (`+₹800/day`, `₹0` security deposit) options.
  - Automatic **10% off** (7–14 days) and **15% off** (15+ days) long-trip discounts.
  - Itemized **5% GST** (`2.5% CGST + 2.5% SGST`) calculation and **date-overlap conflict protection**.
- **Printable GST Tax Invoice:**
  - Dedicated print-ready invoice view (`booking-invoice.php`) with booking reference (`RYDE-YYYY-XXXX`), customer KYC/DL details, and refundable deposit summary.
- **Security & Modern UI Motion:**
  - Password hashing via `password_hash()` / `password_verify()` with transparent legacy MD5 auto-upgrade.
  - Prepared PDO statements, XSS escaping (`htmlspecialchars`), scroll-progress indicator, 3D tilt fleet cards, brand marquee, and `prefers-reduced-motion` support.
- **Admin Operations Console (`/admin/`):**
  - Confirmed Revenue (`₹`), Chart.js fleet & booking analytics, reservation confirmation/cancellation, and full CRUD for Indian fleet attributes.

---

## Tech Stack

- **Backend:** PHP 7.4+ / 8.x (PDO)
- **Database:** MySQL 5.7+ / MariaDB 10.3+
- **Frontend:** HTML5, CSS3 (`modern-ryde.css`), Bootstrap 3, JavaScript (`ryde-motion.js`), jQuery, Chart.js, DataTables

---

## Local Setup (XAMPP)

1. **Start Services:** Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. **Import Database:**
   - Open `http://localhost/phpmyadmin`
   - Create a database named `carrental`
   - Import `carrental/sqlfile/carrental.sql`
3. **Run the App:**
   - **Option A (Built-in PHP server):**
     ```powershell
     C:\xampp\php\php.exe -S localhost:8000 -t D:\Ryde\carrental
     ```
     Open `http://localhost:8000/` (and `http://localhost:8000/admin/`).
   - **Option B (XAMPP `htdocs`):**
     Copy `carrental/` to `C:\xampp\htdocs\carrental` and open `http://localhost/carrental/`.

### Demo Credentials
- **Customer:** `test@gmail.com` / `Test@12345`
- **Admin (`/admin/`):** `admin` / `Test@12345`

---

## License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.  
Copyright &copy; 2026 **Mohit Manik Bhatt**.
