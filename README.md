# eDoc - Doctor Appointment System

A comprehensive web-based platform for managing doctor appointments, specifically designed for healthcare providers and patients. This system streamlines the scheduling process, making it easier for patients to find doctors and for doctors to manage their consultations.

## 🚀 Features

- **Admin Dashboard**: Manage doctors, patients, and view system statistics.
- **Doctor Portal**: Manage schedules, view upcoming appointments, and access patient details.
- **Patient Portal**: Search for doctors, book appointments, and view booking history.
- **Real-time Scheduling**: Dynamic availability based on doctor schedules.
- **Secure Authentication**: Dedicated login for Admin, Doctors, and Patients.

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL

## 📋 Prerequisites

- **XAMPP** or **WAMP** (or any PHP/MySQL environment)
- PHP 7.3+
- MySQL 5.7+

## ⚙️ Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone https://github.com/YOUR_USERNAME/DoctorApp.git
   ```

2. **Database Setup**:
   - Open **phpMyAdmin**.
   - Create a new database named `doctor-db` (or as specified in `connection.php`).
   - Import the `SQL_Database.sql` file provided in the root directory.

3. **Configure Connection**:
   - Open `connection.php` and ensure the database credentials match your local setup:
     ```php
     $database = new mysqli("localhost", "root", "", "doctor-db");
     ```

4. **Run the App**:
   - Move the project folder to your `htdocs` (XAMPP) or `www` (WAMP) directory.
   - Start Apache and MySQL from your control panel.
   - Open your browser and navigate to `http://localhost/DoctorApp`.

## 🔑 Test Credentials

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@edoc.com` | `123` |
| **Doctor** | `doctor@edoc.com` | `123` |
| **Patient** | `patient@edoc.com` | `123` |

---

Developed for recruitment purposes to demonstrate full-stack PHP/MySQL capabilities.
