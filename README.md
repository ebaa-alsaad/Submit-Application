# Laravel Application Form

## Description
This is a Laravel-based web application that allows users to submit applications with the following features:

- User authentication.
- Submit contact info, date of birth, gender, country, comments.
- Upload multiple files (images & PDFs).
- Generate a PDF summary of the submitted application.
- Send email notification to admin with attached files and PDF.

---

## Features

- Modern form layout with TailwindCSS.
- Ajax form submission.
- Validation messages and error handling.
- PDF generation using `barryvdh/laravel-dompdf`.
- Emails using Laravel's Mailable system.

---

## Installation

1. Clone the repository:
```bash
git clone https://github.com/ebaa-alsaad/Submit-Application.git
cd Submit-Application
composer install
npm install

Set up environment file
cp .env.example .env
 
Update .env with your database credentials.

Set mail credentials for email notifications

Run database migrations
php artisan migrate

php artisan serve
