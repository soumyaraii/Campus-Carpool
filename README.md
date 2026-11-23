# CampusCarpool

A student ride-sharing web application built with PHP, MySQL, HTML, CSS, JavaScript and Bootstrap 5.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- MySQL / MariaDB
- A modern browser

## Run locally
1. Extract the `campuscarpool_work` folder into XAMPP's `htdocs` directory.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Create/import the database by selecting **Import** and uploading `database/campuscarpool.sql`.
5. If you already have an older `campuscarpool` database, select it in phpMyAdmin and import `database/migration_002_schema_compatibility.sql` once. This safely adds the `users.gender` and `rides.preferences` columns if they are missing. For a fresh install, the main SQL file already includes both columns.\n6. Check `config/db.php`. The default XAMPP settings are:
   - host: `localhost`
   - database: `campuscarpool`
   - username: `root`
   - password: empty
7. Visit `http://localhost/campuscarpool_work/`.

## Women-only rides
- Female drivers (profile gender = Female) see a **"Women riders only"** tick box on *Offer a ride* / *Edit ride*.
- Women-only rides are hidden from every non-female user (Find rides, Dashboard, ride page) and cannot be booked or accepted by them (enforced on the server).
- Female passengers get extra search filters: **Women-only rides** and **Female drivers only**.
- Existing databases: import `database/migration_003_women_only.sql` once (adds `rides.women_only`).

## Car details
- Drivers enter the car name/model and car number when offering a ride (editable later).
- Passengers see them only after the driver accepts their request (My bookings, ride page, trip page).
- Existing databases: run `database/migration_004_car_details.sql` once.

## First use
- Register using an email address and password.
- Log in, offer a ride, or search for rides.
- A second account can request a seat.
- The driver can accept/reject requests from **My Rides**.
- Seats are deducted only when a request is accepted.

## Project structure
- `index.php`, `login.php`, `register.php`: public pages
- `dashboard.php`, `offer-ride.php`, `find-ride.php`, `ride-details.php`, `my-rides.php`, `my-bookings.php`, `profile.php`: app pages
- `api/`: JSON endpoints used by the frontend
- `config/`: database and app configuration
- `includes/`: shared layout and authentication helpers
- `css/`, `js/`: frontend assets
- `database/campuscarpool.sql`: database schema

## Notes
- This is a college-project starter, not a production ride-hailing service.
- It does not include payments, live GPS tracking, real-time chat, email verification or map routing.
- Use test accounts and sample data. Do not publish real student phone numbers or personal information.
- If your teammate already has APIs, keep the page UI and update the API URLs/payloads in `js/` to match their backend.
