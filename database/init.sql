USE iot_platform;


CREATE Table Locations(
    loc_id INT PRIMARY KEY AUTO_INCREMENT ,
    nom VARCHAR(50) NOT NULL ,
    adresse VARCHAR(50) NOT NULL ,
    description TEXT

) ;

CREATE Table Devices(
    dev_id INT PRIMARY KEY AUTO_INCREMENT ,
    nom VARCHAR(50) NOT NULL ,
    serial_numero VARCHAR(50) UNIQUE NOT NULL ,
    etat ENUM('En ligne', 'Hors ligne', 'En maintenance') NOT NULL,
    loc_id INT NOT NULL,
    Foreign Key (loc_id) REFERENCES Locations(loc_id) 

) ;


CREATE Table Sensors(
    sensor_id INT PRIMARY KEY AUTO_INCREMENT ,
    nom VARCHAR(50) NOT NULL ,
    type_sensor VARCHAR(50) NOT NULL ,
    unite VARCHAR(50) NOT NULL ,
    dev_id INT NOT NULL,
    Foreign KEY (dev_id) REFERENCES Devices(dev_id) ON DELETE CASCADE

) ;

CREATE Table Mesures(
    mesure_id INT PRIMARY KEY AUTO_INCREMENT ,
    Valeur DECIMAL(10,2) NOT NULL ,
    date_mesure DATETIME NOT NULL  ,
    sensor_id INT NOT NULL,
    Foreign KEY (sensor_id) REFERENCES Sensors(sensor_id) ON DELETE CASCADE

);


CREATE Table GroupsEqp(
    grEqp_id INT PRIMARY KEY AUTO_INCREMENT ,
    nom VARCHAR(50) NOT NULL ,
    description TEXT
) ;

CREATE TABLE Device_Groups (
    dev_id INT NOT NULL,
    grEqp_id INT NOT NULL,

    PRIMARY KEY (dev_id, grEqp_id),

    FOREIGN KEY (dev_id)
        REFERENCES Devices(dev_id) ON DELETE CASCADE,

    FOREIGN KEY (grEqp_id)
        REFERENCES GroupsEqp(grEqp_id) ON DELETE CASCADE
);



INSERT INTO Locations (nom, adresse, description)
VALUES
('Laboratoire A', 'Marrakech', 'Laboratoire principal'),
('Salle B', 'Casablanca', 'Salle informatique');


INSERT INTO Devices (nom, serial_numero, etat, loc_id)
VALUES
('Device1', 'SN001', 'En ligne', 1),
('Device2', 'SN002', 'Hors ligne', 1),
('Device3', 'SN003', 'En maintenance', 2);

INSERT INTO Sensors (nom, type_sensor, unite, dev_id)
VALUES
('Sensor1', 'Temperature', 'Celsius', 1),
('Sensor2', 'Humidity', '%', 1),
('Sensor3', 'Pressure', 'Pa', 2),
('Sensor4', 'Temperature', 'Celsius', 3);


INSERT INTO Mesures (valeur, date_mesure, sensor_id)
VALUES
(25.5, '2026-12-15 11:00:00', 1),
(27.2, '2026-12-15 10:05:00', 1),
(60.0, '2026-12-15 10:20:00', 2),
(65.0, '2026-12-15 03:05:00', 2),
(1013.5, '2026-12-15 12:00:00', 3),
(30.5, '2026-12-15 11:30:00', 4);

INSERT INTO GroupsEqp (nom, description)
VALUES
('Securite', 'Groupe de surveillance'),
('Temperature', 'Groupe de controle temperature'),
('Energie', 'Groupe de surveillance energetique');


INSERT INTO Device_Groups (dev_id, grEqp_id)
VALUES
(1, 1),
(1, 2),
(2, 1),
(3, 3);