# CampusCarpool

### A smarter way to share rides.

CampusCarpool is a full-stack web application designed to simplify ride-sharing among university students. It connects students travelling along similar routes, helping them reduce commuting costs, coordinate journeys and promote sustainable transportation.

## Overview

Traditional carpooling through group chats often leads to scattered information, uncertain seat availability and communication gaps. CampusCarpool addresses these challenges by providing a centralized platform for publishing rides, discovering available trips and managing bookings.

## Key Features

- **User Authentication:** Account registration, login and session-based authentication.
- **Offer a Ride:** Publish rides with pickup locations, destinations, departure times, fares and vehicle details.
- **Find a Ride:** Search available rides using location, destination and date filters.
- **Booking Management:** Request seats, accept or reject passenger requests and cancel bookings.
- **Dynamic Seat Management:** Automatically update seat availability when bookings are accepted or cancelled.
- **Women-Only Rides:** Gender-based ride preferences and female-driver filtering for eligible users.
- **Vehicle Privacy:** Vehicle model and registration details are revealed to passengers after booking acceptance.
- **Ride Management:** Edit, cancel and complete rides.
- **Ratings and Feedback:** Drivers and passengers can rate each other after completed trips.
- **Responsive Interface:** User-friendly interface built with Bootstrap and custom CSS.

## Tech Stack

| Component | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| UI Framework | Bootstrap 5 |
| Backend | PHP |
| Database | MySQL |
| Database Connectivity | PHP PDO |
| API Communication | Fetch API, JSON |
| Development Environment | XAMPP, Apache, phpMyAdmin |
| Version Control | Git, GitHub |

## System Architecture

The application follows a modular architecture with separate frontend pages, backend API endpoints, reusable validation components and a relational database.

```text
User Interface
      |
HTML / CSS / Bootstrap
      |
JavaScript (Fetch API)
      |
PHP API Endpoints
      |
Authentication & Validation
      |
PDO / Prepared Statements
      |
MySQL Database
```

## Technical Highlights

- Password hashing and verification using PHP's built-in functions.
- Session-based authentication and authorization.
- Parameterized SQL queries using PDO prepared statements.
- Database transactions and row-level locking to maintain consistent seat availability.
- Foreign keys and database constraints to maintain data integrity.
- Centralized input validation and reusable backend components.
- Soft deletion of cancelled rides to preserve ride history.
- JSON-based communication between frontend and backend.

## Project Structure

```text
Campus-Carpool/
├── api/
│   ├── auth/
│   ├── bookings/
│   ├── profile/
│   ├── ratings/
│   └── rides/
├── config/
│   ├── config.php
│   └── db.php
├── database/
│   ├── campuscarpool.sql
│   └── migration files
├── includes/
├── css/
├── js/
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── find-ride.php
├── offer-ride.php
├── my-rides.php
├── my-bookings.php
├── profile.php
└── README.md
```

## Database Design

The application uses a relational database to manage users, rides, bookings and feedback.

| Table | Purpose |
|---|---|
| users | Stores account and profile information |
| rides | Stores ride details and seat availability |
| bookings | Manages passenger requests and booking status |
| ratings | Stores post-trip ratings |

## Screenshots

### Home Page

![Home Page](screenshots/home.png)

### User Dashboard

![Dashboard](screenshots/dashboard.png)

### Find a Ride

![Find Ride](screenshots/find-ride.png)

### Offer a Ride

![Offer Ride](screenshots/offer-ride.png)

### Booking Management

![Booking Management](screenshots/bookings.png)

### Backend API Testing

<img width="305" height="157" alt="image" src="https://github.com/user-attachments/assets/d4858051-498c-4958-b09c-463e2af99ae6" />


### Database Schema

![Database Schema](screenshots/database.png)

## Installation and Local Setup

### Prerequisites

- XAMPP
- PHP
- MySQL
- Git
- Web browser

### 1. Clone the repository

```bash
git clone YOUR_REPOSITORY_URL
```

### 2. Configure the local server

Move the project folder into the XAMPP `htdocs` directory and name it `CampusCarpool`.

```text
C:/xampp/htdocs/CampusCarpool/
```

Start Apache and MySQL from the XAMPP Control Panel.

### 3. Set up the database

- Open `http://localhost/phpmyadmin`.
- Create a database named `campuscarpool`.
- Import `database/campuscarpool.sql`.
- Apply any required incremental migrations according to their SQL instructions.

### 4. Configure the application

Verify the database credentials in `config/db.php` and the base URL in `config/config.php`.

### 5. Run the application

Open the following URL in your browser:

```text
http://localhost/CampusCarpool/
```

**Setup note:** The ratings table was created separately during local development. Its schema must be added to the database setup files for the ratings functionality to work on a fresh installation.

## Testing

The application was tested locally for:

- Account registration and login
- Ride creation and search
- Passenger booking requests
- Driver acceptance of booking requests
- Seat availability updates
- Ride cancellation
- Database record management

API responses were inspected using browser developer tools, and database records were verified using phpMyAdmin.

## Future Enhancements

- Map integration and location-based ride matching
- Real-time notifications
- University email verification
- Recurring ride scheduling
- Online payment integration
- Environmental impact tracking

## Developers

This project was collaboratively developed as part of the Open Source Technologies coursework at Indira Gandhi Delhi Technical University for Women (IGDTUW).

- **Soumya Rai** — Co-developer
- **Tanya Sharma** — Co-developer

---

Making campus commuting more affordable, convenient and sustainable through shared mobility.
