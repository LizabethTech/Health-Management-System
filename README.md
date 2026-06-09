 🏥 MediFlow HMS — Hospital Management System

A complete web-based hospital management system built with PHP, HTML, CSS, and JavaScript (no frameworks required).

---

📋 Features

| Module | Description |
|--------|-------------|
| **Dashboard** | Live statistics, patient journey guide, recent patients |
| **Registration** | Full patient registration with emergency contact |
| **Emergency (ER)** | Fast-track admission for critical patients |
| **Triage** | Vitals recording (BP, temp, pulse, SpO₂, weight/BMI), priority assignment |
| **Consultation** | Doctor diagnosis, prescription, referral routing |
| **Laboratory** | 20 test types, result entry, status tracking |
| **Pharmacy** | Multi-medication prescriptions, dispensing queue |
| **Patient Records** | Full search + complete history with timeline view |

---

## 🚀 Installation

### Requirements
- PHP 7.4+ (with PDO_MySQL extension)
- MySQL 5.7+ or MariaDB 10+
- Apache or Nginx web server (or PHP built-in server for testing)

### Steps

**1. Set up the database**
```sql
-- In MySQL/phpMyAdmin, run:
SOURCE setup.sql;
```
Or via terminal:
```bash
mysql -u root -p < setup.sql
```

**2. Configure database connection**

Edit `includes/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'hospital_db');
```

**3. Place files on your server**

Copy the entire `hospital/` folder to your web root (e.g. `htdocs/`, `www/`, or `public_html/`).

**4. Quick test with PHP built-in server**
```bash
cd hospital/
php -S localhost:8000
```
Then open: http://localhost:8000

---

## 🗂 Project Structure

```
hospital/
├── index.php          ← Main application UI
├── api.php            ← All AJAX API endpoints
├── setup.sql          ← Database schema
├── includes/
│   └── db.php         ← Database connection & init
├── css/
│   └── style.css      ← Complete stylesheet
└── js/
    └── app.js         ← All frontend JavaScript
```

---

## 🔄 Patient Workflow

```
Arrival
  │
  ▼
[1] Reception → Registration (or Emergency fast-track)
  │
  ▼
[2] Nurse → Triage (vitals + priority level)
  │
  ▼
[3] Doctor → Consultation (diagnosis + referral)
  │
  ├──→ [4] Laboratory (tests requested → results entered)
  │
  └──→ [5] Pharmacy (prescription → dispensing)
```

---

## 🔒 Security Notes for Production

1. Use HTTPS (TLS certificate)
2. Add user authentication (login system)
3. Use environment variables for DB credentials
4. Set proper file permissions (`chmod 750` for PHP files)
5. Enable PHP error logging (not display)
6. Add CSRF protection to forms
7. Implement role-based access (nurse, doctor, pharmacist, admin)

---

 📞 Support

System built for educational and healthcare use. Customize as needed for your facility's requirements.

 Author

Elizabeth Mramba
14325044/T.24
BSC.MICT( BACHELOR OF SCIENCE IN MATHEMATICS AND INFORMATION COMPUTER TECHNOLOGY WITH EDUCATION

Hospital Management System Project

---

 License

This project was developed for educational, learning, and demonstration purposes.

© 2026 LizabethTech. All Rights Reserved.
