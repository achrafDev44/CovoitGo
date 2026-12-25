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
    FOREIGN KEY (trip_id) REFERENCES trips(id)	
);

CREATE TABLE reviews (
	id INT PRIMARY KEY AUTO_INCREMENT,
	user_id INT NOT NULL,
	trip_id INT NOT NULL,
	rating INT  NULL,
    comment TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);

-- Données de test 
INSERT INTO users(name,email,phone,password)
VALUES
('diyaa','diyaa@gmail.com','0612345678','test1'),
('abdo','abdo@gmail.com','0634768732','test2'),
('amine','amine@gmail.com','0680612942','test3'),
('younes','younes@gmail.com','0698765432','test4'),
('alaa','alaa@gmail.com','0617965429','test5');

-- ajouter trajet
INSERT INTO trips(ville_depart,ville_arrivee,trip_date,trip_time,seats_available,user_id,price)
VALUES
('marrakech','casablanca','2027-01-05','08:00:00',3,1,120.00),
('rabat','tanger','2027-01-06','09:30:00',2,2,90.00),
('agadir','marrakech','2027-01-07','07:00:00',3,3,100.00),
('fes','rabat','2027-01-08','10:00:00',4,4,110.00),
('casablanca','agdir','2027-01-09','06:30:00',2,5,150.00);

SELECT trips.id,trips.ville_depart,trips.ville_arrivee,trips.trip_date,trips.price,users.name AS conducteur
FROM trips
INNER JOIN users
ON trips.user_id=users.id;


-- compter le nombre de trajets publies par chaque conducteur
SELECT users.name AS conducteur, COUNT(trips.id) AS nombre_trajets
FROM users
INNER JOIN trips
ON trips.user_id=users.id
GROUP BY users.id,users.name
ORDER BY nombre_trajets DESC;


-- insérer les réservations
INSERT INTO reservations(user_id,trip_id,status,seats_booked)
VALUES
(2,1,'confirmed',2),
(3,1,'confirmed',1),
(1,2,'confirmed',1),
(4,2,'pending',1),
(3,3,'confirmed',2),
(5,4,'confirmed',1),
(2,4,'pending',2),
(1,5,'confirmed',2);

--  calculer le nombre total de places réservées pour chaque trajet avec SUM()
SELECT trip_id,SUM(seats_booked) AS total_places_reservees
FROM reservations
GROUP BY trip_id;

-- modifier l prix 
UPDATE trips
SET price = 130
WHERE id = 1;

-- ajouter 3 avis de test
INSERT INTO reviews(user_id,trip_id,rating,comment)
VALUES
(2,1,5,'excellent trajet'),
(3,1,4,'Conducteur ponctuel'),
(5,4,5,'tres bone experience');

-- supprimer un avis avec DELETE
DELETE FROM reviews
WHERE id =3;


