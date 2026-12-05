# Ryde India — Self-Drive & Chauffeur Car Rental Portal

**Live Website:** [https://rydeindia.gt.tc/](https://rydeindia.gt.tc/) &bull; **Admin Console:** [https://rydeindia.gt.tc/admin/](https://rydeindia.gt.tc/admin/)

A modern, responsive Indian car rental web application built with **PHP (PDO)**, **MySQL**, **Bootstrap 3**, and a custom **CSS3 + Vanilla JS** motion system. Designed for transparent **INR (`₹`)** billing, city-hub filtering across India, live fare & GST calculation, printable GST tax invoices, and an analytics-backed Admin Console.

> **Author:** Mohit Manik Bhatt (Haldwani, Uttarakhand, India)  
> **Contact:** mohitmbhatt22@gmail.com &bull; +91 9458162649  
> **Links:** [LinkedIn](https://www.linkedin.com/in/mohitmanikbhatt) &bull; [GitHub](https://github.com/mohitmanikbhatt) &bull; [Portfolio](https://web.mybharat.gov.in/youth-publicprofile/details/mohitmanikbhatt)  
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

## Live Cloud Deployment (GitHub + Backend Server + Managed MySQL)

This repository includes a production `Dockerfile`, `railway.toml`, `render.yaml`, `/health.php`, and **automatic first-boot database seeding** (`ensureRydeSchema()`).

1. **Push to GitHub** (`ryde-india`).
2. **Deploy Backend + MySQL (Railway or Render + TiDB/Aiven):**
   - Connect your GitHub repository to **Railway** (add a **MySQL** service and link `MYSQL_URL` / `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE`), **or** deploy via **Render** Blueprint (`render.yaml`) + a free MySQL database (e.g. **Aiven** or **TiDB Cloud**) with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_SSL=true`.
3. Open your generated HTTPS URL — on the very first visit, `ensureRydeSchema()` automatically creates all tables and seeds the 13 Indian cars, brands, pages, and demo accounts.

---

## License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.  
Copyright &copy; 2026 **Mohit Manik Bhatt**.
