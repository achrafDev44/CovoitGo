CREATE DATABASE IF NOT EXISTS covoitgo;
USE covoitgo;

CREATE TABLE users (
    id  INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL ,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(50) NOT NULL,
    password VARCHAR(250) NOT NULL
);

CREATE TABLE trips (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ville_depart VARCHAR(50)  NOT NULL,
    ville_arrivee VARCHAR(50)  NOT NULL,
    trip_date DATE NOT NULL,
    trip_time  TIME NOT NULL,
    seats_available  INT NOT NULL,
    user_id INT NOT NULL,
    price DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE reservations (
	id INT PRIMARY KEY AUTO_INCREMENT,
	user_id INT NOT NULL,
	trip_id INT NOT NULL,
	status  ENUM ('pending','cancelled','confirmed') NOT NULL,
	seats_booked INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(trips_id)	
);

CREATE TABLE reviews (
	id INT PRIMARY KEY AUTO_INCREMENT,
	user_id INT NOT NULL,
	trip_id INT NOT NULL,
	rating INT  NULL,
    comment TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(trips_id)
)