
# FindMe

## Project Description

FindMe is a web application developed to help people report lost and found cases in a simple and organized way.

The platform allows users to submit reports about:
- lost items
- found items
- pets
- children
- homeless individuals

Users can choose whether the case is Lost or Found, select a category, fill in a report form, upload an image, and submit the report. All reports are stored in a MySQL database and displayed on the Reports page, where users can view report details and delete reports when needed.

This project was developed as part of a Web Application Development course and includes both front-end and back-end components.

## Technologies Used

The project was developed using the following technologies:

- **HTML5** for page structure
- **CSS3** for styling, layout, and animations
- **JavaScript** for interactivity and image preview
- **PHP** for back-end logic and form handling
- **MySQL** for database storage
- **XAMPP** as the local development environment
- **phpMyAdmin** for database management

## Setup and Execution Instructions

This project is designed to run locally using **XAMPP**.

### 1. Download or clone the project
Download the project from GitHub and place the folder inside:

`C:\xampp\htdocs\FindMe`

### 2. Start XAMPP
Open **XAMPP Control Panel** and start the following services:
- Apache
- MySQL

### 3. Create the database
Open phpMyAdmin in your browser:

`http://localhost/phpmyadmin`

Create a database named:

`findme_db`

### 4. Create the reports table
Run the following SQL inside the `findme_db` database:

sql
CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('lost', 'found') NOT NULL,
    category ENUM('item', 'pet', 'child', 'homeless') NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    contact VARCHAR(255) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

### 5. Check the database connection
Open the file `config/database.php` and make sure the connection settings are correct:

- Host: `localhost`
- Username: `root`
- Password: empty by default in XAMPP
- Database: `findme_db`

### 6. Run the project
Open the following link in your browser:

`http://localhost/FindMe/index.php`