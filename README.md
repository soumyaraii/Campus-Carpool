# 🚗 CampusCarpool

### A Smarter Way to Share Campus Rides

---

## 📌 Overview

CampusCarpool is a full-stack web application designed to simplify ride-sharing among university students. It connects students travelling along similar routes, enabling affordable, convenient and sustainable daily commuting.

The platform provides a centralized system for:

- 🚘 Offering and discovering rides
- 📍 Route-based ride searching
- 🎟️ Seat booking and management
- 👩 Women-only ride preferences
- ⭐ Post-trip ratings and feedback
- 🌱 Sustainable campus transportation

---

## 🚀 Key Features

### 🔹 1. User Authentication

- User registration and login
- Session-based authentication
- Secure password hashing
- Personalized user profiles

### 🔹 2. Ride Publishing

- Publish rides with pickup and destination locations
- Specify departure time, available seats and fare
- Add vehicle details and ride preferences
- Edit, cancel or complete rides

### 🔹 3. Smart Ride Search

- Search rides by pickup location, destination and date
- View available seats and fare information
- Filter rides based on preferences
- Discover active and upcoming rides

### 🔹 4. Booking Management

- Request seats in available rides
- Accept or reject passenger requests
- Track booking status
- Cancel eligible bookings

### 🔹 5. Dynamic Seat Management

- Automatically update seat availability upon booking acceptance
- Restore available seats after eligible cancellations
- Prevent overbooking using database transactions and row-level locking

### 🔹 6. Women-Only Rides & Privacy

- Women-only ride options for eligible drivers
- Female-driver search filters
- Restricted access to vehicle details until booking confirmation

### 🔹 7. Ratings & Feedback

- Post-trip ratings for drivers and passengers
- Feedback mechanism to encourage accountability

### 🔹 8. Responsive User Interface

- Clean and intuitive navigation
- Responsive layouts using Bootstrap 5
- Dedicated dashboards for ride and booking management

---

## ⚙️ Tech Stack

### 💻 Frontend

- HTML5
- CSS3
- JavaScript
- Bootstrap 5

### 🧠 Backend

- PHP
- PHP Data Objects (PDO)
- Session-based authentication
- JSON API endpoints

### 🗄️ Database

- MySQL
- Relational database design
- Foreign keys and constraints
- Transactions and row-level locking

### 🔧 Development Tools

- XAMPP
- Apache
- phpMyAdmin
- Git & GitHub
- Visual Studio Code

---

## 🏗️ System Architecture

CampusCarpool follows a modular architecture that separates the user interface, application logic, API endpoints and database operations.

```mermaid
flowchart TD
    A[User] --> B[Frontend Interface]
    B --> C[JavaScript Fetch API]
    C --> D[PHP API Endpoints]

    D --> E[Authentication]
    D --> F[Ride Management]
    D --> G[Booking Management]
    D --> H[Ratings and Profiles]

    E --> I[Validation and Authorization]
    F --> I
    G --> I
    H --> I

    I --> J[PDO Database Layer]
    J --> K[(MySQL Database)]

    K --> L[JSON Response]
    L --> B
```

---

## 🔄 Working Mechanism

### 📝 Step 1: Register or Login

Students create an account or log in to access their personalized dashboard.

### 🚘 Step 2: Offer a Ride

A driver publishes a ride by entering:

- Pickup location
- Destination
- Departure date and time
- Available seats
- Fare per seat
- Vehicle details and preferences

### 🔍 Step 3: Find a Ride

Passengers search for available rides based on their route and travel date.

### 🎟️ Step 4: Request a Seat

The passenger submits a booking request, initially marked as pending.

### ✅ Step 5: Booking Confirmation

The driver accepts or rejects the request. Upon acceptance, the available seat count is automatically updated.

### ⭐ Step 6: Complete the Ride

After an eligible ride is completed, drivers and passengers can rate each other.

---

## 🔐 Security & Technical Highlights

- **Password Hashing:** Passwords are stored using PHP's password hashing functions rather than plain text.
- **Prepared Statements:** PDO parameterized queries help prevent SQL injection.
- **Session Management:** Authentication checks restrict unauthorized access.
- **Input Validation:** Reusable validation functions ensure consistent request processing.
- **Database Transactions:** Related booking and seat availability updates are processed together.
- **Row-Level Locking:** Concurrent booking operations are handled to prevent inconsistent seat counts.
- **Data Integrity:** Foreign keys, unique constraints and validation rules maintain database consistency.
- **Soft Deletion:** Cancelled rides remain in the database to preserve ride history.

---

## 🗄️ Database Design

The application uses a relational database to manage users, rides, bookings and ratings.

| Table | Description |
|---|---|
| `users` | Stores user accounts and profile information |
| `rides` | Stores ride details, preferences and seat availability |
| `bookings` | Manages passenger requests and booking status |
| `ratings` | Stores post-trip ratings |

### 📊 Database Relationships

```mermaid
erDiagram
    USERS ||--o{ RIDES : publishes
    USERS ||--o{ BOOKINGS : requests
    RIDES ||--o{ BOOKINGS : receives
```

### 🗂️ Core Database Schema

<img width="304" height="187" alt="Screenshot 2026-12-01 125058" src="https://github.com/user-attachments/assets/83e002ce-89ec-467b-9c8a-6dcdcfe4c115" />

---

## 📂 Project Structure

```text
Campus-Carpool/
│
├── api/
│   ├── auth/
│   ├── bookings/
│   ├── profile/
│   ├── ratings/
│   └── rides/
│
├── config/
│   ├── config.php
│   └── db.php
│
├── database/
│   ├── campuscarpool.sql
│   └── migration files
│
├── includes/
├── css/
├── js/
├── screenshots/
│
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

## 📸 Screenshots


### 🔑 Login Interface

![Login Interface](screenshots/login.png)

---

### 📊 User Dashboard

<img width="1600" height="834" alt="WhatsApp Image 2026-12-01 at 14 53 19" src="https://github.com/user-attachments/assets/5a5a6ee3-172f-4494-b539-cfcb00f4224a" />

---

### 🚘 Offer a Ride

<img width="1600" height="828" alt="WhatsApp Image 2026-12-01 at 14 53 49" src="https://github.com/user-attachments/assets/0003a1ab-2f86-429d-92dc-3983b4cfb815" />

---

### 🔍 Find a Ride

<img width="1600" height="688" alt="WhatsApp Image 2026-12-01 at 14 55 13" src="https://github.com/user-attachments/assets/d7ccbea5-e336-410d-9afc-39489cd111d6" />

---

### 📍 Ride Details

![Ride Details](screenshots/ride-details.png)

---

### 🎟️ Booking Management

<img width="1600" height="763" alt="WhatsApp Image 2026-12-01 at 14 55 41" src="https://github.com/user-attachments/assets/33ff8c2b-472e-4bb4-9762-482f75c20832" />

---

### 👩 Women-Only Ride Preferences

<img width="1051" height="825" alt="WhatsApp Image 2026-12-01 at 14 53 59" src="https://github.com/user-attachments/assets/7746362b-a699-4bcf-bd97-7c7556eef6bf" />

---

## 🧪 Backend & API Testing

The application was tested locally using browser developer tools and phpMyAdmin to verify API responses and database operations.

### 🚗 Ride Creation

<img width="304" height="140" alt="Screenshot 2026-12-01 124734" src="https://github.com/user-attachments/assets/ae06ef60-3243-48f4-8991-a6608d2b8ea8" />

### 🎟️ Passenger Booking Request

<img width="305" height="143" alt="Screenshot 2026-12-01 124804" src="https://github.com/user-attachments/assets/4aad1b32-9cb4-41b7-90c0-25333ce11d19" />

### ✅ Booking Acceptance

<img width="303" height="145" alt="Screenshot 2026-12-01 124830" src="https://github.com/user-attachments/assets/2a2add69-95a5-4da1-a2ec-d00addcb8c27" />

### Testing Coverage

- Account registration and login
- Ride creation and search
- Passenger booking requests
- Driver acceptance and rejection
- Seat availability management
- Ride cancellation

---

## 📈 Advantages

### ✅ 1. Cost-Effective Transportation

Helps students reduce daily commuting expenses through shared rides.

### ✅ 2. Convenient Ride Coordination

Centralizes route details, departure times and booking decisions.

### ✅ 3. Privacy-Oriented Features

Provides women-only ride preferences and controlled vehicle information visibility.

### ✅ 4. Sustainable Mobility

Encourages shared transportation and reduces dependence on individual vehicles.

### ✅ 5. Campus Connectivity

Connects students travelling along similar routes and strengthens campus interaction.

---

## 🛠️ Installation & Setup

### Prerequisites

- XAMPP
- PHP
- MySQL
- Git
- Web browser

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/soumyaraii/Campus-Carpool.git
```

### 2️⃣ Configure XAMPP

Move the project folder into the XAMPP `htdocs` directory.

```text
C:/xampp/htdocs/CampusCarpool/
```

Start Apache and MySQL from the XAMPP Control Panel.

### 3️⃣ Import the Database

- Open `http://localhost/phpmyadmin`
- Create a database named `campuscarpool`
- Import `database/campuscarpool.sql`
- Apply required migrations according to their instructions

### 4️⃣ Configure the Application

Verify database credentials in:

```text
config/db.php
```

Check the application base URL in:

```text
config/config.php
```

### 5️⃣ Run the Application

Open your browser and navigate to:

```text
http://localhost/CampusCarpool/
```

---

## ⚠️ Current Limitations

- Currently configured for local development.
- Ride coordination depends on user-entered location information.
- The ratings table requires additional database setup in the current version.
- Online payments and live location tracking are not implemented.

---

## 🔮 Future Improvements

- 🗺️ Google Maps integration
- 📍 Location-based ride matching
- 🔔 Real-time booking notifications
- 🎓 University email verification
- 💳 Online payment integration
- 📅 Recurring ride scheduling
- 🌱 Carbon footprint and environmental impact tracking
- ☁️ Cloud deployment

---

## 👥 Developers

Developed collaboratively as part of the Open Source Technologies coursework at **Indira Gandhi Delhi Technical University for Women (IGDTUW)**.

- **[Soumya Rai](https://github.com/soumyaraii)**
- **[Tanya Sharma](https://github.com/tannie903)**

---

## 📄 Conclusion

CampusCarpool demonstrates how full-stack web development, relational database management and secure booking workflows can be combined to address real-world campus transportation challenges.

The platform aims to make everyday commuting more accessible, affordable and sustainable for students.

---

⭐ If you found this project useful, consider giving it a star!

🌱 Share rides. Save costs. Travel sustainably.
