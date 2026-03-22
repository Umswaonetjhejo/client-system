
CREATE DATABASE client_system;
USE client_system;

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    client_code VARCHAR(6) UNIQUE
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    surname VARCHAR(100),
    email VARCHAR(255)
);

CREATE TABLE client_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    contact_id INT,
    UNIQUE(client_id, contact_id)
);
