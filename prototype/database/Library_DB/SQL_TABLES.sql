CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE Roles (
	role_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	role_name ENUM('Member', 'Librarian') NOT NULL
);

INSERT INTO roles (role_name) VALUES ('Member'), ('Librarian');

CREATE TABLE Users (
	user_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	username VARCHAR(120) NOT NULL UNIQUE,
	email VARCHAR(150) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	role_id INT NOT NULL,
	FOREIGN KEY (role_id) REFERENCES Roles(role_id)
);

CREATE TABLE Books (
	book_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	bk_status ENUM('Available', 'Reserved', 'Borrowed') NOT NULL DEFAULT 'Available',
	title VARCHAR(175) NOT NULL,
	author VARCHAR(125) NOT NULL
);

CREATE TABLE Reservations (
	reservation_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	res_status ENUM('Active', 'Cancelled', 'Completed') NOT NULL,
	user_id INT NOT NULL,
	book_id INT NOT NULL,
	FOREIGN KEY (user_id) REFERENCES Users(user_id),
	FOREIGN KEY (book_id) REFERENCES Books(book_id)
);

CREATE TABLE Loans (
	loan_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	ln_status ENUM('Active', 'Returned'),
	user_id INT NOT NULL,
	book_id INT NOT NULL,
	FOREIGN KEY (user_id) REFERENCES Users(user_id),
	FOREIGN KEY (book_id) REFERENCES Books(book_id)
);