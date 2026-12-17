#Travel Mini Guide

## 1. Project Overview

**Travel Mini Guide** is a web-based travel information platform developed to help users explore different travel destinations and access useful information about them.

The website provides information about various destinations, including their names, locations, categories, descriptions, photographs, and estimated budgets. It also includes user registration and login facilities to provide a personalized experience.

An administrator can securely access the admin panel to manage destination information and view registered user details.

The project aims to make travel information easily accessible through a simple, attractive, and user-friendly interface.

## 2. Features

### User Features
- User Registration and Login.
- Secure password storage using password hashing.
- User profile management and profile information display.
- Profile picture upload.
- Browse different travel destinations.
- Search destinations by title, location, category, and description.
- View destination photographs and detailed information.
- View estimated travel budgets.
- Secure logout functionality.

### Admin Features
- Restricted administrator login.
- No public administrator registration.
- Add new travel destinations.
- Upload destination photographs.
- Edit existing destination information.
- Manage travel destination details.
- View registered users' information.
- Access user details without displaying their passwords.

## 3. Technologies Used

The project is developed using the following technologies:

- **HTML5:** Used to create the structure of web pages.
- **CSS3:** Used for styling, layouts, backgrounds, and responsive design.
- **JavaScript:** Used for client-side interactions.
- **PHP:** Used for server-side programming and application logic.
- **MySQL:** Used to store user and travel destination information.
- **PDO:** Used to establish database connectivity and execute database queries securely.
- **WAMP Server:** Used as the local development environment.
- **Visual Studio Code:** Used as the code editor.

## 4. Database Information

The project uses a MySQL database named `life-travel-guide`.

The database contains the following main tables:

### Users Table
Stores registered users' information, such as:
- Username
- Password (hashed)
- Full Name
- Mother's Name
- Father's Name
- Phone Number
- Date of Birth
- Email
- Nationality
- Gender
- Age
- Profile Picture

### Trips Table
Stores travel destination information, including:
- Trip ID
- Destination Title
- Location
- Category
- Description
- Estimated Budget
- Destination Image

## 5. Project Categories

The website supports different travel categories:

- Mountains
- Beaches
- Historical Places
- Adventure
- Nature
- Religious Places
- Other

## 6. Installation and Setup

Follow these steps to run the project locally:

1. Install and start the WAMP Server.
2. Copy the project folder into the `www` directory of WAMP.
3. Start Apache and MySQL services.
4. Open phpMyAdmin through your local server.
5. Create a MySQL database named `life-travel-guide`.
6. Create the required database tables.
7. Update the database connection details in the PHP files if required.
8. Open your web browser.
9. Enter the following URL:

   `http://localhost/life-travel-mini-guide/`

10. The project homepage will appear.

## 7. Project Structure

The project contains PHP files responsible for different functionalities, including:

- `index.php` – Homepage of the website.
- `user.php` – User portal containing registration and login options.
- `register.php` – Handles new user registration.
- `login.php` – Handles user authentication.
- `welcome.php` – Displays the user dashboard and travel destinations.
- `admin_login.php` – Administrator login page.
- `add_trip.php` – Handles the addition of new destinations.
- `edit_trip.php` – Handles destination updates.

Additional files include CSS stylesheets, JavaScript code, and folders for uploaded images.

## 8. Security Features

- Passwords are stored using secure password hashing.
- Password verification is performed during login.
- Prepared statements are used for database queries.
- Session management is used for authentication.
- Restricted access to administrator functionalities.
- Input validation is implemented for form submissions.

## 9. Future Enhancements

The project can be further improved by introducing:

- Online hotel and flight booking facilities.
- Google Maps integration.
- User reviews and destination ratings.
- Travel itinerary planning.
- Favourite destination lists.
- Advanced search and filtering options.
- Improved mobile responsiveness.

## 10. Conclusion

Life & Travel Mini Guide is designed to provide a convenient platform for exploring travel destinations and accessing essential travel information. The project demonstrates the practical implementation of frontend development, backend programming, database management, user authentication, and administrator-controlled content management.

**Project Type:** Web-Based Application  
**Project Name:** Life & Travel Mini Guide
