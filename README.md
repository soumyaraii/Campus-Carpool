# CampusCarpool

A smarter way to share rides. CampusCarpool is a web application for students who travel along the same route. A student with spare seats publishes a trip; other students search for it and request a seat — all in one place instead of scattered group-chat messages.

# Features
Accounts – register and log in with secure password hashing and session handling.
Offer a ride – drivers publish pickup, destination, departure time, seats, fare and vehicle/car details.
Find rides – passengers search by pickup point, destination and date; results update without a page reload.
Booking management – passengers request seats; drivers accept or reject requests from My rides; passengers track status and cancel from My bookings.
Safe seat counting – seats are deducted only when a request is accepted, using database transactions and row locks so the last seat cannot be double-booked.
Women-only rides – female drivers can offer women-only rides; female passengers can filter for them or for female drivers.
Privacy – car model and registration number are revealed to a passenger only after acceptance.
Ratings – after a finished ride, driver and passenger can rate each other (1–5 stars).
Ride management – drivers can edit, cancel (soft delete) or mark a ride completed.

## Tech Stack
Layer	Technology
Frontend	HTML, CSS, Bootstrap 5, JavaScript (Fetch API)
Backend	PHP 8+ (PDO, prepared statements, sessions)
Database	MySQL / MariaDB (InnoDB)
Local server	XAMPP (Apache + MySQL), phpMyAdmin

## Project structure
CampusCarpool/
├── index.php, register.php, login.php      # public pages
├── dashboard.php, find-ride.php, offer-ride.php, edit-ride.php,
│   ride-details.php, my-rides.php, my-bookings.php,
│   profile.php, trip.php, chat.php         # application pages
├── api/                                    # JSON endpoints
│   ├── auth/      (login, register, logout)
│   ├── bookings/  (create, update)
│   ├── profile/   (update)
│   ├── ratings/   (create)
│   └── rides/     (create, search, update, cancel, complete)
├── config/        (config.php, db.php)     # app + database setup
├── database/      (campuscarpool.sql, migration_001 … migration_005)
├── includes/      (auth-check, validation, preferences, ratings, women-only, navbar, footer)
├── css/                                    # stylesheets
└── js/                                     # frontend scripts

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

## Database Overview
users – student accounts and profile details (email is unique).
rides – ride details; driver_id references users.
bookings – passenger requests; references both rides and users; unique on (ride_id, passenger_id).
ratings – star ratings; references bookings and users; unique on (booking_id, rater_id).

## Security Practices Used
Passwords stored with password_hash() and checked with password_verify()
PDO prepared statements throughout (protection against SQL injection)
Session cookies set HttpOnly and SameSite=Lax; session ID regenerated after login/registration
Server-side validation of all ride, profile and booking input
Transactions + SELECT … FOR UPDATE to protect seat availability

## Notes
- This is a college-project starter, not a production ride-hailing service.
- It does not include payments, live GPS tracking, real-time chat, email verification or map routing.
- Use test accounts and sample data. Do not publish real student phone numbers or personal information.
- If your teammate already has APIs, keep the page UI and update the API URLs/payloads in `js/` to match their backend.
