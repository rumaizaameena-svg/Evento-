
# EVENTO – Smart Event Organizer

## Project Overview

EVENTO is a full-stack web application designed to simplify and automate event planning and management. It provides a centralized platform for users to organize events, book venues, select vendors, and manage budgets efficiently.

The system aims to reduce manual errors, prevent duplicate venue bookings, and provide an organized event planning experience through authentication and role-based access control.

## Objectives

- Simplify the event planning and management process.
- Provide a centralized platform for event-related services.
- Prevent duplicate venue bookings.
- Improve vendor and venue availability management.
- Assist users in managing event budgets.
- Provide secure and role-based access to the system.

## Key Features

- User registration and login
- Role-Based Access Control (RBAC)
- Separate User, Admin, and Vendor dashboards
- Event creation and management
- Venue booking and availability checking
- Double-booking prevention
- Catering, decoration, photography, and transportation services
- Vendor availability management
- Automated budget validation
- Responsive user interface

## System Modules

### User Module

- Register and log in to the system.
- Create and manage events.
- Select available venues.
- Choose vendor services.
- Manage event budgets.
- Update profile information.

### Admin Module

- Manage venues.
- Manage vendors.
- View and manage events.
- Manage registered users.
- Monitor platform activities.

### Vendor Module

- Access the vendor dashboard.
- Add service availability.
- Manage available services.
- Update or delete service details.
- View event-related information.

## Technologies Used

| Category | Technologies |
|---|---|
| Frontend | HTML, CSS, JavaScript, Bootstrap 5 |
| Backend | PHP |
| Database | MySQL |
| Local Server | XAMPP, Apache |
| Development Tools | Visual Studio Code, phpMyAdmin |

## System Architecture

EVENTO follows a three-tier architecture:

### 1. Presentation Layer

Handles user interaction through web pages, forms, and dashboards developed using HTML, CSS, JavaScript, and Bootstrap 5.

### 2. Application Layer

Uses PHP to process user requests, manage authentication, handle bookings, validate budgets, and enforce business logic.

### 3. Database Layer

Uses MySQL to store and manage user information, events, venues, vendor services, and booking details.

## Security Features

- Password hashing
- Session-based authentication
- Role-based access control
- Input validation
- Error handling

## Installation and Setup

### Prerequisites

- XAMPP
- PHP
- MySQL
- Web browser
- Git (optional)

### Steps to Run Locally

1. Clone or download the project repository.
2. Place the EVENTO project folder inside the XAMPP `htdocs` directory.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin.
5. Create the database and import the project's SQL schema.
6. Update the database connection configuration if required.
7. Open the following URL in your browser:

   http://localhost/Evento/

## Future Enhancements

- Online payment integration
- Cloud deployment
- Mobile application development
- Automated event notifications and reminders
- Additional vendor services
- Advanced reporting and analytics

## Project Status

Developed and functionally tested in a local XAMPP environment as an academic mini project.

## Conclusion

EVENTO provides a centralized and efficient solution for event planning by integrating venue booking, vendor management, budget validation, and role-based access control into a single web application. It demonstrates the practical implementation of full-stack web development and database management concepts.
