# Linker — Job Portal System

**Linker** is a full-stack web-based job portal application that connects **Job Seekers** and **Employers**, with an **Admin** dashboard for platform management. Built with PHP, MySQL, HTML/CSS/JavaScript (Bootstrap 5), and a Ratchet PHP WebSocket server for real-time messaging.

---

## Features

### Job Seekers
- **Account & Authentication**: Register/Login with email & password, Google Sign-In integration, and email-based password reset.
- **Job Discovery**: Browse and search jobs by title, location, type (`Full-time`, `Part-time`, `Internship`, `Contract`), and skills.
- **Job Applications & Bookmarks**: Apply to jobs with cover letters, track application status (`Pending`, `Accepted`, `Rejected`), and bookmark/save jobs.
- **Profile & Resume Management**: Edit profile details, skills, experience, portfolio links, and upload/download resumes.
- **Job Preferences & Alerts**: Set preferred job type, location, and expected salary to receive tailored job alerts.
- **Interviews & Notifications**: View scheduled interviews and real-time notifications.
- **Real-Time Chat**: WebSocket-powered messaging with employers.

### Employers
- **Company Profile**: Manage employer profile and company branding/logos.
- **Job Posting & Management**: Create, view, and delete job listings.
- **Applicant Tracking**: Review applications, shortlist candidates, update application statuses, download resumes, and schedule interviews.
- **Real-Time Chat & Notifications**: Communicate directly with applicants.

### Admin
- **Admin Dashboard**: Manage platform users and job postings (`admin-dashboard.html`, `backend/admin-*.php`), and generate reports.

---

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5.2, Font Awesome 6, Bootstrap Icons, Google Fonts (`Inter`)
- **Backend**: PHP (>= 7.4), `ext-mysqli`, `ext-json`
- **Database**: MySQL (`linker_db1`)
- **Real-Time Server**: [Ratchet](https://github.com/ratchetphp/Ratchet) (`cboden/ratchet ^0.4.4`) via Composer

---

## Project Structure

```text
linker_v01.9.5/
├── assets/                 # Static images and visual assets
├── backend/                # PHP API endpoints, auth, and WebSocket chat server
│   ├── db.php              # MySQL database connection (linker_db1)
│   └── chat-server.php     # Ratchet WebSocket server (port 8080)
├── database/               # SQL dump (linker_db1 (1).sql)
├── doc/                    # Setup guides (email & URL configuration)
├── nav_bar/                # Role-based navigation bar templates
├── public/                 # Frontend HTML pages, CSS, and admin views
├── uploads/                # Uploaded resumes, company logos, and profile images
├── composer.json           # PHP dependencies (cboden/ratchet)
├── composer.lock           # Locked dependency versions
├── dbsetup.txt             # Reference SQL schema
└── README.md               # Project documentation
```

---

## Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP >= 7.4)
- [Composer](https://getcomposer.org/) (for WebSocket dependencies)

### 1. Database Setup
1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Create a database named `linker_db1`.
4. Import `database/linker_db1 (1).sql` into `linker_db1` (or refer to `dbsetup.txt`).
5. Verify database credentials in `backend/db.php` (defaults to `localhost`, user `root`, empty password, database `linker_db1`).

### 2. Install PHP Dependencies
Run Composer in the project root to install Ratchet and its dependencies:
```bash
composer install
```

### 3. Configure URLs & Email (Optional)
- **Password Reset URLs**: See [`doc/QUICK_URL_SETUP.md`](doc/QUICK_URL_SETUP.md) to update hardcoded local paths to match your XAMPP folder path.
- **Email / SMTP**: See [`doc/email-setup-guide.md`](doc/email-setup-guide.md) to configure Gmail SMTP with XAMPP `sendmail`.

### 4. Run the Application
1. Place the project folder inside your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\linker`).
2. Start the WebSocket chat server (optional, for real-time chat):
   ```bash
   php backend/chat-server.php
   ```
3. Open your browser and navigate to:
   ```text
   http://localhost/linker/public/index.html
   ```
