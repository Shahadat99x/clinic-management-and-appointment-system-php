📌 Clinic Management & Appointment System (PHP)

A complete PHP-based Clinic Management & Online Appointment Booking System with separate dashboards for Admin, Doctors, and Patients.
The system allows users to register, book appointments, manage schedules, upload medical reports, send email notifications, and more.

This project was originally built as a university/hobby project and later improved for learning and portfolio purposes.

🚀 Features
Patient Module

Patient registration & login

Book appointments (date, time, doctor selection)

View/cancel upcoming appointments

Download prescriptions & reports

Inbox for doctor messages

Doctor Module

Doctor login & profile management

View all assigned patients

Approve or update appointment status

Upload medical reports (PDF/JPG)

Write & upload prescriptions

Send messages to patients

Admin Module

Admin login panel

Add/manage doctors

View all patients

View all appointments

Convert a user to a doctor account

Delete users (patients or doctors)

System-wide management panel

System Features

PHPMailer SMTP-based email notifications

Clean UI using HTML/CSS

MySQL database integration

Role-based dashboards

Secure password hashing

Report and prescription uploads

Fully mobile responsive

🗂 Folder Structure
App/
│
├── admin/                # Admin dashboard pages
├── ajax/                 # AJAX handlers (time slots, doctors, etc.)
├── assets/               # CSS, JS, images, doctor profile photos
│   ├── css/
│   ├── js/
│   ├── img/
│   └── profiles/
│
├── doctor/               # Doctor dashboard pages
├── includes/             # DB config, PHPMailer, functions, headers
├── patient/              # Patient dashboard
│
├── app.sql               # Database structure
├── index.php             # Landing page
├── login.php             # Login page
└── register.php          # Registration page

🛠️ Installation Guide
1. Clone the repository
git clone https://github.com/Shahadat99x/clinic-management-and-appointment-system-php.git

2. Move into project
cd clinic-management-and-appointment-system-php

3. Import the database

Open phpMyAdmin

Create a new database:

appointments


Import file:

app.sql

4. Configure database connection

Edit includes/db.php:

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'appointments';

5. Configure SMTP (optional)

Edit includes/send_email.php:

$mail->Host       = 'smtp.gmail.com';
$mail->Username   = 'your-email@gmail.com';
$mail->Password   = 'your-app-password';


For security:

Use Gmail App Password

Never commit real credentials

🔒 Security Notes

Your current repository contains only sanitized demo SMTP details, which is safe.

Recommended for your next improvements:

Move sensitive config (email/DB credentials) into .env

Add .gitignore to prevent committing secrets

Use prepared statements for all SQL queries

📸 Screenshots (placeholders)

You can upload images to the repo and replace these paths:

Feature	Screenshot
<img width="2220" height="1394" alt="image" src="https://github.com/user-attachments/assets/f4603849-e0f5-4f3e-884d-779a057432ba" />
<img width="2540" height="1079" alt="image" src="https://github.com/user-attachments/assets/c4e68ba9-4b60-4414-9cb2-6bd7ac052f2b" />
<img width="1284" height="1279" alt="image" src="https://github.com/user-attachments/assets/6799698f-8238-450d-b920-b70ff0da63aa" />
<img width="2538" height="1245" alt="image" src="https://github.com/user-attachments/assets/f7315230-39c8-4d1f-bc37-7f1756e355c9" />
<img width="2092" height="907" alt="image" src="https://github.com/user-attachments/assets/c135001e-ea39-414f-9a08-c4768face506" />





Doctor Dashboard	

Patient Booking Page	
📚 Technologies Used

PHP (Core PHP)

MySQL

HTML/CSS

JavaScript

AJAX

PHPMailer

Bootstrap (optional)

👨‍💻 Author

Shahadat Hossain
Portfolio: (add link if you want)
GitHub: https://github.com/Shahadat99x

⭐ Contributions

This project is open for improvements and extensions.
Pull requests are welcome.

If you want, I can also create:

.gitignore for PHP projects

A logo/banner for your repo

Badges (Built With, License, PHP version, etc.)

A short YouTube demo script if you want to make a portfolio video

Just tell me.
