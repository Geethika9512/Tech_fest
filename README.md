# TechFest - Event Management Website

A web-based technical fest management system developed using PHP, MySQL, HTML, CSS, and JavaScript. It simplifies participant registration, demo payment processing, ticket generation, and event administration.

**Features**

- Participant registration and detail management
- Demo payment simulation
- Ticket generation and download
- Admin login and dashboard
- Event information, agenda, speakers, and venue details

**Technologies Used**

- HTML, CSS, JavaScript
- PHP
- MySQL
- XAMPP

**System Architecture**

The application follows a three-layer architecture:

- Presentation Layer - HTML, CSS, and JavaScript
- Application Layer - PHP for registration, login, demo payment, ticket generation, and admin dashboard
- Data Layer - MySQL database (techfest_db)

**Participant Workflow**

Registration -> Save Participant Details -> Pending Status -> Demo Payment Simulation -> Save Payment Record -> Confirm Registration -> Generate Ticket -> Download Ticket

**Admin Workflow**

Admin Login -> Verify Credentials -> Create Session -> Admin Dashboard -> View Participant Records

**Database Structure**

Database Name: techfest_db

- users - Stores participant details and registration status.
- admins - Stores administrator account details.
- pay - Stores demo payment records.

Database setup file: database/database.sql

**Project Structure**

    techfest/
    |
    |-- assets/
    |   |-- css/
    |   |-- images/
    |   |-- js/
    |
    |-- database/
    |   |-- database.sql
    |
    |-- .gitignore
    |-- README.md
    |-- connection.example.php
    |-- index.html
    |-- about.html
    |-- agenda.html
    |-- speakers.html
    |-- venue.html
    |-- contact.html
    |-- register.html
    |-- register.php
    |-- payment.php
    |-- demo_payment.php
    |-- ticket.php
    |-- thankyou.html
    |-- admin_login.html
    |-- admin_login.php
    |-- admin_dashboard.php
    |-- logout.php

**Installation and Setup**

1. Install XAMPP on your system.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Place the project folder inside C:\xampp\htdocs\.
4. Open phpMyAdmin at http://localhost/phpmyadmin/.
5. Import database/database.sql to create the database and tables.
6. Copy connection.example.php and rename it to connection.php.
7. Configure your local MySQL credentials in connection.php.
8. Open http://localhost/techfest/ in your browser.

**Important Notes**

- Payment functionality is only a demo simulation.
- No real money is transferred.
- Database credentials and private participant information should never be uploaded to GitHub.
- Configure strong administrator credentials and secure authentication before deployment.
- This project is intended for educational purposes and local demonstration.

**Future Enhancements**

- Integration with a real payment gateway
- Email notifications for registration and payment confirmation
- Improved administrator authentication and security
- Enhanced reporting and participant management

**License**

Developed for educational purposes.
