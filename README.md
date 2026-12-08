<div align="center">

![University Event Portal](./docs/images/thumbnail.png)

# University Event Portal

**From Notice Board to Dashboard**

A web portal that brings every event at Rajarata University of Sri Lanka into one place. Students discover and register for events, organisers manage them from start to finish, staff help run them and sponsors support them.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/XAMPP-Apache-FB7A24?logo=xampp&logoColor=white)

ICT 1108 Skill Development Project I · Group 20 · **Team 404**
Faculty of Technology, Rajarata University of Sri Lanka

</div>

---

## 📖 Table of contents

1. [About the project](#-about-the-project)
2. [Features](#-features)
3. [Screenshots](#-screenshots)
4. [Technologies](#-technologies)
5. [System architecture](#-system-architecture)
6. [Database](#-database)
7. [How to run the project](#-how-to-run-the-project)
8. [Sample accounts](#-sample-accounts)
9. [Project structure](#-project-structure)
10. [Team and contributions](#-team-404-and-contributions)

---

## 🎯 About the project

At most universities, event news is spread across notice boards, WhatsApp groups and paper forms. Students miss events, organisers count registrations by hand and sponsors don't know who to contact.

**University Event Portal** solves this with one central website:

- **Students and external visitors** find events, register in a few clicks, pay for paid events and get a QR ticket by email.
- **Organisers (admins)** create and publish events, check people in at the door, invite academic staff, review feedback and gallery uploads, and approve sponsorships.
- **Academic staff** accept invitations to judge, speak or help at events.
- **Sponsors** find events that need support, send proposals with attachments and chat with the organisers.
- **The super admin** manages every user and admin account and can see an activity log of every important action.

---

## ✨ Features

| Area | What it does |
| --- | --- |
| 🔐 **Accounts** | Register, sign in, "remember me", forgot password with a 6 digit email OTP, hashed passwords, role-based access for 6 roles |
| 📆 **Events** | Search and filter by category, faculty, date and price, event details page, capacity and registration deadline checks |
| 🎟️ **Tickets** | One-click registration for free events, simulated card / wallet / bank payment for paid events, QR code tickets, PDF download, "add to calendar" |
| 👤 **Student dashboard** | Overview, my events, my tickets, my feedback, notifications, profile and settings |
| 🧑‍🏫 **Staff dashboard** | Event invitations (accept or decline with a note) and a personal schedule |
| 🤝 **Sponsor dashboard** | Sponsorship opportunities, proposal drafts, attachments, proposal status and messages with organisers |
| 🛠️ **Admin dashboard** | Create, edit and publish events, participants and check-in, CSV export, invite staff, moderate feedback and gallery, sponsorship decisions, announcements |
| 🛡️ **Super admin dashboard** | System overview, user management, sponsor approval, admin accounts, activity log with CSV export |
| ✉️ **Emails** | Welcome, OTP, ticket, event reminder, staff invitation, sponsorship decision and account emails |
| 🖼️ **Gallery** | Photos and videos from past events, uploaded by admins and approved before they go public |

---

## 📸 Screenshots

| Landing page | Browse events |
| --- | --- |
| ![Landing page](./docs/images/screen-landing.png) | ![Browse events](./docs/images/screen-events.png) |
| **Event details** | **Sign in** |
| ![Event details](./docs/images/screen-event-details.png) | ![Sign in](./docs/images/screen-signin.png) |

---

## 🛠️ Technologies

| Layer | Technology | Used for |
| --- | --- | --- |
| Frontend | HTML5, Tailwind CSS 4 (CDN), JavaScript | Pages, layout and interactions |
| Frontend | XMLHttpRequest (AJAX) | Sending forms to the backend without reloading |
| Frontend | QRCode.js, html2canvas, jsPDF | Drawing QR tickets and saving them as PDF |
| Backend | PHP 8.2 | Business logic, sessions and security |
| Backend | PHPMailer | Sending emails through Gmail SMTP |
| Backend | phpdotenv (Composer) | Reading database and email settings from `.env` |
| Database | MySQL 8 | Storing users, events, tickets, payments, feedback and more |
| Server | XAMPP (Apache) | Running the project locally |
| Design | Figma | UI design and design system |
| Tools | Git, GitHub, VS Code, MySQL Workbench, Asana | Version control, coding, ER diagram and project management |

---

## 🏗️ System architecture

The portal follows a **three-tier architecture**: the presentation layer runs in the browser, the application layer is PHP on Apache, and the data layer is MySQL.

```mermaid
flowchart LR
    subgraph P["Presentation layer (browser)"]
        UI["PHP pages styled with Tailwind CSS"]
        JS["JavaScript in api/*.js"]
    end

    subgraph A["Application layer (Apache + PHP)"]
        PAGES["Pages and dashboards<br/>index.php, *Dashboard.php"]
        BACK["Backend endpoints<br/>backend/*Process.php"]
        INC["Shared helpers<br/>include/*.php"]
        MAIL["Email service<br/>PHPMailer"]
        CRON["Daily reminders<br/>cron/sendReminders.php"]
    end

    subgraph D["Data layer"]
        DB[("MySQL<br/>uep_db")]
        FILES[["Uploaded files<br/>assets/Uploads"]]
    end

    UI -- "page request" --> PAGES
    JS -- "AJAX form data" --> BACK
    BACK -- "JSON answer" --> JS
    PAGES --> INC
    BACK --> INC
    INC -- "prepared statements" --> DB
    BACK --> FILES
    BACK --> MAIL
    CRON --> DB
    CRON --> MAIL
    MAIL -- "SMTP" --> GMAIL(["Gmail"])
```

**How a request works:**

1. The user fills in a form, for example the sign in form.
2. JavaScript in `api/signin.js` sends the data to `backend/signInProcess.php` with AJAX.
3. The backend file checks the data, talks to MySQL through the `Database` class in `database/DBConnection.php` (always with prepared statements) and answers with JSON.
4. JavaScript shows the errors under the fields, or moves the user to the next page.

**User roles and what they can open:**

```mermaid
flowchart TB
    G["Guest"] --> PUB["Public pages<br/>events, announcements, gallery"]
    S["Student / External user"] --> SD["Student dashboard"]
    ST["Academic staff"] --> STD["Staff dashboard"]
    SP["Sponsor"] --> SPD["Sponsor dashboard"]
    AD["Admin"] --> ADD["Admin dashboard<br/>(own events)"]
    SA["Super admin"] --> SAD["Super admin dashboard<br/>(all events and users)"]
```

---

## 🗄️ Database

- The database is called `uep_db` and has **28 tables**.
- The full ER diagram is in [`diagrams/ER-diagram.md`](./diagrams/ER-diagram.md).
- `database/uep_db.sql` creates every table and fills them with sample data.
- `database/migrations` shows step by step how the database changed while the system was built.

Main tables: `user`, `admin`, `event`, `event_registration`, `event_ticket`, `payment`, `event_feedback`, `sponsorship`, `sponsorship_request`, `chat_with_admin`, `staff_invitation`, `announcement`, `media_gallery`, `notification` and `activity_log`.

---

## 🚀 How to run the project

### What you need

- [XAMPP](https://www.apachefriends.org/) with PHP 8.2 or newer
- MySQL 8 (the one in XAMPP works too)
- [Composer](https://getcomposer.org/)
- A Gmail account with an [app password](https://support.google.com/accounts/answer/185833) if you want real emails to be sent

### Steps

1. **Get the code** into the XAMPP `htdocs` folder. Keep the folder name `university_event_portal`.
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/darshana-wishwajith/university_event_portal.git
   cd university_event_portal
   ```
2. **Install the PHP packages.**
   ```bash
   composer install
   ```
3. **Create the `.env` file.** Copy `.env.example` to `.env` and fill in your values:
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=uep_db
   DB_USER=root
   DB_PASSWORD=your_mysql_password
   EMAIL_APP_PASSWORD=your_gmail_app_password
   APP_URL=http://localhost/university_event_portal/
   ```
4. **Create the database.** Start Apache and MySQL in the XAMPP Control Panel, then import `database/uep_db.sql`:
   - phpMyAdmin: open http://localhost/phpmyadmin, go to **Import** and choose `database/uep_db.sql`, or
   - command line: `mysql -u root -p < database/uep_db.sql`
5. **Open the portal** at http://localhost/university_event_portal/

### Putting it online
To host the portal on InfinityFree or another shared host, follow [docs/DEPLOY.md](docs/DEPLOY.md). Import `database/uep_db_hosting.sql` there, because it has no `CREATE DATABASE` line.

### Testing tips

- **Emails to `.test` addresses are not sent.** They are saved as HTML files in `email/outbox`, so you can open OTP codes, tickets and temporary passwords in the browser.
- **Payments are simulated.** No real money is taken. Any 16 digit card number works, except `4000 0000 0000 0002`, which is always declined so you can see the error screen.
- **Event reminders** are sent by `cron/sendReminders.php`. Run it once a day with Windows Task Scheduler:
  ```bash
  C:\xampp\php\php.exe C:\xampp\htdocs\university_event_portal\cron\sendReminders.php
  ```

---

## 🔑 Sample accounts

Every sample account uses the password **`Test@1234`**.

| Role | Email |
| --- | --- |
| Student | `student@uep.test` |
| External user | `external@uep.test` |
| Academic staff | `staff@uep.test` |
| Sponsor | `sponsor@uep.test`, `sponsor2@uep.test` |
| Sponsor waiting for approval | `newsponsor@uep.test` |
| Admin | `admin@uep.test`, `admin2@uep.test` |
| Super admin | `superadmin@uep.test` |

---

## 📁 Project structure

```text
university_event_portal/
├── index.php, events.php, eventReview.php ...   Public pages
├── signin.php, register.php, forgotPassword.php  Account pages
├── checkout.php, paymentSuccess.php, ticket.php  Registration, payment and tickets
├── studentDashboard.php   + studentDashboardPages/
├── staffDashboard.php     + staffDashboardPages/
├── sponsorDashboard.php   + sponsorDashboardPages/
├── adminDashboard.php     + adminDashboardPages/
├── superAdminDashboard.php + superAdminDashboardPages/
├── dashboardPages/        Pages every dashboard shares (profile, settings, notifications)
├── backend/               Files the JavaScript sends data to (they answer with JSON)
├── api/                   JavaScript for each part of the site
├── include/               Shared PHP: layouts, helpers and reusable components
├── database/              DBConnection.php, uep_db.sql and migrations/
├── email/                 PHPMailer and the email templates
├── cron/                  Daily event reminder script
├── assets/                Logo, illustrations and uploaded images
├── diagrams/              ER diagram, system flow and architecture
└── docs/images/           Thumbnail and screenshots used in this README
```

---

## 👥 Team 404 and contributions

| Member | Registration no. | Main contributions |
| --- | --- | --- |
| **W.B. Darshana Wishwajith Bandara** *(Team leader)* | ITT/2023/123 | Project planning and task management, system architecture, database design and ER diagram, the `Database` class and backend structure, authentication and security (sign in, register, OTP password reset, hashed passwords, role-based access), event registration, payment simulation and QR ticket system, admin and super admin dashboards, the UI rebuild with the new design system, integration of all modules, testing and code reviews, Git and GitHub management |
| **L.V. Lahiru Sahan Jayarathna** | ITT/2023/122 | Sponsor dashboard (overview, proposals and chat with admins), media gallery pages and image uploads |
| **T.T. Kooragamage** | ITT/2023/004 | Admin event management pages (create event, manage events, event view) and the admin sponsorship review page |
| **H.L. Janeesha Oshadhinee Layangana** | ITT/2023/095 | UI/UX design in Figma, the design system (colours, typography, components), landing page and public page layouts |
| **W.M. Akasha Malindi Wijekoon** | ITT/2023/094 | Student dashboard (my events, my tickets), feedback module and feedback moderation |
| **A.M. Lakshani Navodya** | ITT/2023/062 | Email templates and notifications, daily event reminders, announcements module |
| **R. Arosha Kavindi** | ITT/2023/121 | Staff dashboard and event invitations, system testing and test cases, project report and user documentation |

**Supervisor:** Mr. Dhanushka S. Jayasinghe, Lecturer, Department of Information and Communication Technology, Faculty of Technology, Rajarata University of Sri Lanka.

---

## 📄 License

This project was developed for academic purposes as part of the ICT 1108 Skill Development Project I module. All rights reserved © Team 404.

## 📫 Contact

For questions or feedback, contact the team leader, **Darshana Wishwajith**: itt2023123@tec.rjt.ac.lk
