# StudentDesk

A Student Service Request System built with native PHP and MySQL.

**CCS0043 — Application Development and Emerging Technologies**
Section TB22

## What it does

Students log in and submit a request for a school service (Certificate of Enrollment,
Good Moral Certificate, ID Replacement, and so on) and follow its status. The admin
logs in, sees every request, updates the status, leaves a note for the student, and
manages the list of services offered.

It is a transactional system: requests are constantly being created and updated.

## Features

- Login with two roles (student and admin), passwords stored as hashes
- Student dashboard and admin dashboard with counts per status
- Submit a request (Create)
- View your own requests / view all requests (Read)
- Update a request's status and leave an admin note (Update)
- Manage services: add, edit, delete (full CRUD)
- Filter requests by status and by service
- Access control: a student cannot open the admin pages

## Request statuses

`Pending` → `In Process` → `Ready` → `Released`, or `Rejected`

## Tech

- Native PHP (no framework)
- MySQL
- Plain CSS
- mysqli with prepared statements throughout

## Database

Three tables:

| Table | Purpose |
|---|---|
| `users` | everyone who can log in (role: student or admin) |
| `services` | the services a student may request |
| `requests` | every request; links to `users.id` and `services.id` |

## How to run

1. Install XAMPP. Start **Apache** and **MySQL**.
2. Copy this folder into `C:\xampp\htdocs\studentdesk`
3. Open `http://localhost/phpmyadmin`, click **Import**, choose `db.sql`, click **Go**.
4. Open `http://localhost/studentdesk/`

Full instructions are in `SETUP.txt`.

## Sample logins

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Student | `juan` | `student123` |

(`maria` and `andrea` also work, same student password.)

## Structure

```
config/db.php         database connection
includes/             auth, header, sidebar, footer, helpers
assets/style.css      theme
login.php logout.php index.php
student/              dashboard, new_request, my_requests, view_request
admin/                dashboard, requests, view_request,
                      services, add_service, edit_service, delete_service
db.sql                database + sample data
```
