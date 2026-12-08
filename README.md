# University Event Portal

> From Notice Board to Dashboard 🚀

University Event Portal is a web-based application designed to centralize the management of university events.  
It allows students to view and register for events, organizers to manage event details and participants, and sponsors to connect with organizers — all in one modern and responsive platform.

![University Event Portal Banner](./assets/banner.png)

---

## ✨ Features

- 🔐 **Accounts and roles**: Sign in, register with an email OTP and reset passwords. The roles are student, external user, academic staff, sponsor, admin and super admin.
- 📆 **Events**: Search and filter events, open the details page and register. Paid events use a simulated payment, and every registration gets a QR ticket.
- 👤 **Student dashboard**: My events, tickets, feedback and notifications.
- 🧑‍🏫 **Staff dashboard**: Accept or decline invitations to help at events, and see your schedule.
- 🤝 **Sponsor dashboard**: Browse events that need sponsors, send proposals with attachments and message the organisers.
- 🛠️ **Admin dashboard**: Create and publish events, check in participants, invite staff, moderate feedback and gallery uploads, decide on sponsorships and post announcements.
- 🛡️ **Super admin dashboard**: Manage all users and admins, approve sponsor accounts and read the activity log.
- ✉️ **Emails**: Welcome, OTP, tickets, reminders, invitations and sponsorship decisions.

---

## 🛠️ Tech Stack

- **Frontend**: HTML, Tailwind CSS (CDN), JavaScript
- **Backend**: PHP 8.2
- **Database**: MySQL 8
- **Development Environment**: XAMPP
- **UI/UX Design**: Figma
- **Version Control**: Git & GitHub
- **Project Management**: Asana

---

## 🚀 Setup

1. Copy the project into `D:\xampp\htdocs\university_event_portal` (keep this folder name).
2. Run `composer install` to get the `vendor` folder.
3. Copy `.env.example` to `.env`, then fill in your MySQL password and the Gmail app password used to send emails.
4. Import `database/uep_db.sql` with phpMyAdmin (Import tab) or from the command line:
   ```
   mysql -u root -p < database/uep_db.sql
   ```
   This one file has every table and all the sample data.
5. Open http://localhost/university_event_portal/ in the browser.

The files in `database/migrations` show how the database changed step by step during the rebuild. You don't need to run them, because `uep_db.sql` already includes them.

### Sample accounts

Every sample account uses the password **`Test@1234`**.

| Role | Email |
| --- | --- |
| Student | `student@uep.test` |
| External user | `external@uep.test` |
| Academic staff | `staff@uep.test` |
| Sponsor | `sponsor@uep.test` (Lanka Tech Solutions), `sponsor2@uep.test` (Ceylon Fresh Foods) |
| Sponsor waiting for approval | `newsponsor@uep.test` |
| Admin | `admin@uep.test`, `admin2@uep.test` |
| Super admin | `superadmin@uep.test` |

### Testing tips

- **Emails to `.test` addresses are not sent.** They are saved as HTML files in `email/outbox`, so you can open them in the browser (OTP codes, tickets, temporary passwords and so on).
- **Payments are simulated.** No real money is taken. Any 16 digit card number works, except `4000 0000 0000 0002`, which is always declined so you can test the error screen.
- **Event reminders** are sent by `cron/sendReminders.php` to everyone registered for tomorrow's events. Run it once a day with Windows Task Scheduler:
  ```
  D:\xampp\php\php.exe D:\xampp\htdocs\university_event_portal\cron\sendReminders.php
  ```

### Project folders

| Folder | What is inside |
| --- | --- |
| root `*.php` | Public pages (home, events, event details, gallery, sign in, register, checkout) and one main file for each dashboard |
| `*DashboardPages/` | The sections of each dashboard (`dashboardPages/` holds the ones every role shares) |
| `backend/` | Files that the JavaScript calls. They check the data, update the database and answer with JSON |
| `api/` | JavaScript for each part of the site |
| `include/` | Shared PHP: page layouts, helper functions and reusable parts |
| `email/` | PHPMailer and the email templates |
| `database/` | The full database file and the migrations |
| `diagrams/` | ER diagram (`ER-diagram.md`), system flow and architecture images |

---

## 👥 Team 404

We are a group of seven first-year IT students collaborating on this project as part of our **ICT 1108 Skill Development Project** at the Faculty of Technology, Rajarata University of Sri Lanka.

---

## 📄 License

This project is developed for academic purposes. All rights reserved © Team 404.

---

## 🤝 Contributions

If you’d like to contribute or suggest improvements, feel free to open an issue or create a pull request!

---

### 📫 Contact

For questions or feedback, please contact the team lead:
- 📧 **Darshana**: itt2023123@tec.rjt.ac.lk
