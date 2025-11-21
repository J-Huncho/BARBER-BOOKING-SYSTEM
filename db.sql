CREATE DATABASE barber_db;
USE barber_db;

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(255),
    price DECIMAL(10,2)
);

INSERT INTO services (service_name, price) VALUES
('Haircut', 150),
('Beard Trim', 100),
('Haircut + Beard', 200),
('Kids Cut', 120);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    contact VARCHAR(50) NOT NULL,
    service_id INT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id)
);
    