# CampusCarpool

**Your journey. Our community.**

A full-stack campus ride-sharing platform designed to make student commuting more affordable, convenient and sustainable.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)

![CampusCarpool Dashboard](screenshots/dashboard.png)

---

## Overview

CampusCarpool connects university students travelling along similar routes through a centralized ride-sharing platform.

Traditional ride-sharing arrangements through group chats often result in scattered information, uncertain seat availability and communication gaps. CampusCarpool simplifies this process by integrating ride discovery, publishing, booking management and passenger preferences into a single application.

## Key Features

| Feature | Description |
|---|---|
| User Authentication | Account registration, login and session management |
| Ride Publishing | Create, edit, cancel and complete rides |
| Ride Discovery | Search rides by pickup location, destination and date |
| Booking Management | Request, accept, reject and cancel bookings |
| Dynamic Seat Management | Automatically update seat availability based on booking status |
| Women-Only Rides | Gender-based ride preferences and female-driver filtering |
| Vehicle Privacy | Reveal vehicle details after booking acceptance |
| Ratings and Feedback | Post-trip ratings for drivers and passengers |
| Responsive Interface | Consistent and responsive user experience |

---

## Tech Stack

| Layer | Technologies |
|---|---|
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5 |
| Backend | PHP |
| Database | MySQL |
| Database Connectivity | PHP PDO |
| API Communication | Fetch API, JSON |
| Development Environment | XAMPP, Apache, phpMyAdmin |
| Version Control | Git, GitHub |

---

## System Architecture

The application follows a modular architecture that separates presentation, application logic and database operations.

```mermaid
flowchart TD
    A[User Interface] --> B[JavaScript Fetch API]
    B --> C[PHP API Endpoints]
    C --> D[Authentication and Validation]
    D --> E[Application Logic]
    E --> F[PDO Database Layer]
    F --> G[(MySQL Database)]
    G --> H[JSON Response]
    H --> A
```

### Application Workflow

1. Students register or log in to access their dashboard.
2. Drivers publish rides with route, departure time, fare and seat details.
3. Passengers search for suitable rides and request seats.
4. Drivers accept or reject booking requests.
5. Seat availability is updated automatically upon acceptance or eligible cancellation.
6. After completing a ride, eligible participants can submit ratings.

---


### Dashboard

<img width="1600" height="834" alt="WhatsApp Image 2026-12-01 at 14 53 19" src="https://github.com/user-attachments/assets/5a5a6ee3-172f-4494-b539-cfcb00f4224a" />

### Login Interface

<img width="1600" height="832" alt="WhatsApp Image 2026-12-01 at 23 21 26" src="https://github.com/user-attachments/assets/6a5c5827-9fa9-40aa-a082-d66d3855cb62" />

### Offer a Ride

<img width="1600" height="828" alt="WhatsApp Image 2026-12-01 at 14 53 49" src="https://github.com/user-attachments/assets/0003a1ab-2f86-429d-92dc-3983b4cfb815" />

### Find a Ride

<img width="1600" height="688" alt="WhatsApp Image 2026-12-01 at 14 55 13" src="https://github.com/user-attachments/assets/d7ccbea5-e336-410d-9afc-39489cd111d6" />

### Ride Details

<img width="1600" height="833" alt="WhatsApp Image 2026-12-01 at 23 22 19" src="https://github.com/user-attachments/assets/89fad9a3-4254-461c-b2a2-a1893a85f539" />

### Booking Management

<img width="1600" height="763" alt="WhatsApp Image 2026-12-01 at 14 55 41" src="https://github.com/user-attachments/assets/33ff8c2b-472e-4bb4-9762-482f75c20832" />

### Women-Only Ride Preferences

<img width="1051" height="825" alt="WhatsApp Image 2026-12-01 at 14 53 59" src="https://github.com/user-attachments/assets/7746362b-a699-4bcf-bd97-7c7556eef6bf" />

---

## Technical Highlights

- **Authentication and Authorization:** Session-based access control and ownership validation for protected operations.
- **Password Security:** Password hashing and verification using PHP's built-in functions.
- **SQL Injection Prevention:** Parameterized queries through PDO prepared statements.
- **Concurrency Management:** Database transactions and row-level locking to maintain consistent seat availability.
- **Input Validation:** Centralized validation functions shared across API endpoints.
- **Data Integrity:** Foreign keys, unique constraints and relational database design.
- **Ride History:** Soft deletion of cancelled rides to preserve historical records.
- **Modular Backend:** Dedicated API endpoints for authentication, rides, bookings, profiles and ratings.

---

## Database Design

The relational database manages user accounts, ride information, passenger bookings and feedback.

| Table | Purpose |
|---|---|
| `users` | User accounts and profile information |
| `rides` | Ride details, preferences and seat availability |
| `bookings` | Passenger requests and booking status |
| `ratings` | Post-trip ratings |

### Core Database Relationships

```mermaid
erDiagram
    USERS ||--o{ RIDES : publishes
    USERS ||--o{ BOOKINGS : requests
    RIDES ||--o{ BOOKINGS : receives
```

### Database Schema

<img width="304" height="187" alt="Screenshot 2026-12-01 125058" src="https://github.com/user-attachments/assets/83e002ce-89ec-467b-9c8a-6dcdcfe4c115" />

---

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
├── screenshots/
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── find-ride.php
├── offer-ride.php
├── ride-details.php
├── my-rides.php
├── my-bookings.php
├── profile.php
└── README.md
```

---

## Backend Testing

API responses and database operations were tested locally using browser developer tools and phpMyAdmin.

| Operation | Expected Behaviour |
|---|---|
| User Registration | Create a valid user account |
| User Login | Authenticate credentials and initiate a session |
| Ride Creation | Publish a new ride |
| Ride Search | Return matching active rides |
| Booking Request | Create a pending passenger request |
| Booking Acceptance | Confirm booking and update available seats |
| Ride Cancellation | Cancel ride and associated active bookings |

### Ride Creation

<img width="304" height="140" alt="Screenshot 2026-12-01 124734" src="https://github.com/user-attachments/assets/ae06ef60-3243-48f4-8991-a6608d2b8ea8" />

### Booking Request

<img width="305" height="143" alt="Screenshot 2026-12-01 124804" src="https://github.com/user-attachments/assets/4aad1b32-9cb4-41b7-90c0-25333ce11d19" />

### Booking Acceptance

<img width="303" height="145" alt="Screenshot 2026-12-01 124830" src="https://github.com/user-attachments/assets/2a2add69-95a5-4da1-a2ec-d00addcb8c27" /> 

---

## Installation and Setup

### Prerequisites

- XAMPP
- PHP
- MySQL
- Git
- Web browser

### 1. Clone the repository

```bash
git clone https://github.com/soumyaraii/Campus-Carpool.git
```

### 2. Configure the local server

Move the project into the XAMPP `htdocs` directory and name the folder `CampusCarpool`.

```text
C:/xampp/htdocs/CampusCarpool/
```

Start Apache and MySQL using the XAMPP Control Panel.

### 3. Set up the database

- Navigate to `http://localhost/phpmyadmin`.
- Create a database named `campuscarpool`.
- Import `database/campuscarpool.sql`.
- Apply required incremental migrations according to their instructions.

### 4. Configure the application

Verify database credentials and the application base URL in:

```text
config/db.php
config/config.php
```

### 5. Run the application

Navigate to:

```text
http://localhost/CampusCarpool/
```

**Note:** The ratings table requires additional database setup in the current version. Default database credentials are intended for local development only.

---

## Future Enhancements

- Interactive maps and location-based ride matching
- University email verification
- Real-time booking notifications
- Recurring ride scheduling
- Online payment integration
- Environmental impact tracking
- Cloud deployment

---

## Developers

Developed collaboratively as part of the Open Source Technologies coursework at Indira Gandhi Delhi Technical University for Women (IGDTUW).

| Developer | GitHub |
|---|---|
| Soumya Rai | [@soumyaraii](https://github.com/soumyaraii) |
| Tanya Sharma | [@tannie903](https://github.com/tannie903) |

---

*Making campus commuting more affordable, connected and sustainable.*


