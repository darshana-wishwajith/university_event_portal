# Deploying to InfinityFree

These steps put the portal online on a free InfinityFree account, for example at `https://uep.freedev.app`.
The project works in the XAMPP folder (`/university_event_portal/`) and at the root of `htdocs` without code changes, because the web path is worked out automatically.

## 1. Create the database
1. In the InfinityFree control panel open **MySQL Databases** and create a database.
2. Write down the four values the page shows:
   - **MySQL host name**, for example `sql123.infinityfree.com`
   - **MySQL DB name**, for example `if0_12345678_uep`
   - **MySQL user name**, for example `if0_12345678`
   - **MySQL password**, which is your hosting account password. Click "Show" to see it.
3. Open **phpMyAdmin** and click your `if0_...` database on the left.
4. Go to **Import** and choose `database/uep_db_hosting.sql`, then click **Go**.
   Use this file and not `uep_db.sql`, because shared hosts don't allow `CREATE DATABASE`.

## 2. Upload the files
Use this layout: put the files **directly in `htdocs`**, not in a `university_event_portal` subfolder. Then the site opens at your domain (`https://uep.freedev.app/`).

Open the **File Manager** (or use FTP with FileZilla) and upload everything inside the project folder into `htdocs`:
- every `.php` file and the folders `adminDashboardPages`, `api`, `assets`, `backend`, `dashboardPages`, `database`, `email`, `include`, `sponsorDashboardPages`, `staffDashboardPages`, `studentDashboardPages`, `superAdminDashboardPages`
- `script.js`, `favicon.ico` and `.htaccess`
- the **`vendor`** folder (made by `composer install`). Without it every page shows an error.
- your **`.env`** file (see the next step)

You don't need to upload `.git`, `docs`, `diagrams`, `cron` or `README.md`.

## 3. Make the .env file for the host
Copy `.env.example` to `.env` and fill in the values from step 1:

```
DB_HOST=sql123.infinityfree.com
DB_PORT=3306
DB_NAME=if0_12345678_uep
DB_USER=if0_12345678
DB_PASSWORD=your-hosting-account-password
APP_URL=https://uep.freedev.app/
EMAIL_APP_PASSWORD=your-gmail-app-password
```

`DB_HOST` must be the `sqlNNN.infinityfree.com` name, not `localhost`. InfinityFree also blocks connections from outside, so your local XAMPP can't use this database.
The `.htaccess` file blocks anyone from downloading `.env` or the SQL files.

## 4. Fix the 404 page path
On the host the files sit directly in `htdocs`, so open `.htaccess` and change the first rule to:

```
ErrorDocument 404 /404.php
```

## 5. If a page shows "HTTP ERROR 500"
1. In the control panel open **Alter PHP Config**, choose your domain and turn **Display Errors** on.
2. Reload the page. You now see the real PHP error message.
3. Turn Display Errors off again when it is fixed, because visitors can see the messages too.

Common causes:
- **403 Forbidden**: `index.php` is not where the address points. Check that `index.php` sits directly in `htdocs` (not in `htdocs/university_event_portal/university_event_portal/`) and that the upload finished. Also open the full address once, for example `https://uep.freedev.app/index.php`.
- `vendor folder is missing`: upload the `vendor` folder.
- `Can't connect to the database`: check the four `DB_` values in `.env`.
- `Table ... doesn't exist`: import `uep_db_hosting.sql` into the right database.

## 6. Emails
Free hosting has no mail server. The portal sends emails through Gmail SMTP (PHPMailer) with `EMAIL_APP_PASSWORD`, a Google App Password.
InfinityFree sometimes blocks outgoing SMTP. If emails don't arrive, the rest of the site still works. Emails to `.test` addresses are never sent; they are saved in `email/outbox` instead.

## 7. Check it
Open the site, sign in with a sample account from the README (password `Test@1234`) and then change those passwords, or remove the sample accounts before real users join.
