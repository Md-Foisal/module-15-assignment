# Laravel Module 15 Assignment

This repository contains my **Module 15 Assignment** built with **Laravel**.  
The project covers Blade template conversion, database migrations, form submission, and bonus tasks (file upload + cookie).

---

## 🎥 Project Preview Video

[Click here to watch the project presentation video](https://drive.google.com/file/d/1-lfgD64lAreNn0H_8z_jufLtayLosL68/view?usp=drive_link)

---

## 📌 Assignment Tasks

### ✅ Task 1: Template to Blade Conversion (25%)

-   Converted the given Bootstrap template into **Laravel Blade structure**.
-   Created `layouts/app.blade.php` as the **master layout**.
-   Extracted header, footer, and navbar as **partials** and used `@include`.
-   Used `@yield` for dynamic content sections.

---

### ✅ Task 2: Database Design to Migration (25%)

-   Designed database schema based on the provided diagram.
-   Created migration files for all necessary tables.
-   Applied foreign keys, relationships, and constraints properly.
-   Used `php artisan migrate` to generate the database structure.

---

### ✅ Task 3: Form Submission + Response (25%)

-   Implemented a **form** (contact form / task creation).
-   Form submission handled via **POST request**.
-   On submission:
    -   Stores the data in the database.
    -   Redirects to a confirmation page.
    -   Displays a **success message** using Laravel **Session**.

---

### ✅ Task 4: Bonus Task → Cookie + File Upload (15%)

-   Added a **file upload** option in the form.
-   Uploaded files are stored inside `storage/app/public`.
-   On successful upload:
    -   Sets a cookie (e.g., `file_uploaded=true`).
    -   Displays a confirmation message.

---

## 📂 Project Structure

├── app/
├── bootstrap/
├── config/
├── database/
│ ├── migrations/ # Migration files
│ └── seeders/
├── public/
├── resources/
│ ├── views/
│ │ ├── layouts/ # Master layout
│ │ ├── partials/ # Header, Footer, Navbar
│ │ └── pages/ # Blade pages
├── routes/
│ └── web.php # Application routes
├── storage/
├── project.sql # MySQL database file
└── README.md

---

## ⚙️ Installation & Setup

1. Clone the repository:
   `bash
 git 
 cd module-15-assignment
 `
   composer install
   php artisan migrate
   php artisan serve
   🗄️ Database

The database file project.sql is included in the root directory.

Import it into MySQL if needed.

📜 Submission Guidelines Followed

✅ Only Laravel-related files are pushed.

✅ Unnecessary folders like node_modules, vendor, .vscode are excluded.

✅ No commented/unused code.

✅ Included MySQL database file (project.sql).

✅ Video link added inside this README.
