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
    trips_id INT PRIMARY KEY AUTO_INCREMENT,
    ville_depart VARCHAR(50)  NOT NULL,
    ville_arrivee VARCHAR(50)  NOT NULL,
    trip_date DATE NOT NULL,
    trip_time  TIME NOT NULL,
    seats_available  INT NOT NULL,
    user_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE reservations (
	reservations_id INT PRIMARY KEY AUTO_INCREMENT,
	users_id INT NOT NULL,
	trips_id INT NOT NULL,
	status  ENUM ('pending','cancelled','confirmed') NOT NULL,
	seats_booked INT NOT NULL,
    FOREIGN KEY (users_id) REFERENCES users(id),
    FOREIGN KEY (trips_id) REFERENCES trips(trips_id)	
);

CREATE TABLE reviews (
	reviews_id INT PRIMARY KEY AUTO_INCREMENT,
	users_id INT NOT NULL,
	trips_id INT NOT NULL,
	rating INT  NULL,
    comment TEXT,
    FOREIGN KEY (users_id) REFERENCES users(id),
    FOREIGN KEY (trips_id) REFERENCES trips(trips_id)
)