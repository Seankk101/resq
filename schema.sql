CREATE DATABASE resq;
USE resq;

CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE, password VARCHAR(255));
CREATE TABLE facilities(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150), type VARCHAR(30), address VARCHAR(200), phone VARCHAR(30), lat DECIMAL(10,6), lng DECIMAL(10,6));

INSERT INTO facilities(name,type,address,phone,lat,lng) VALUES
('Kenyatta National Hospital','Hospital','Hospital Rd, Nairobi','+254202726300',-1.3011,36.8073),
('The Nairobi Hospital','Hospital','Argwings Kodhek Rd, Nairobi','+254203726300',-1.2934,36.8104),
('Aga Khan University Hospital','Hospital','3rd Parklands Ave, Nairobi','+254203662000',-1.2631,36.8065),
('MP Shah Hospital','Hospital','Shivachi Rd, Parklands','+254204291000',-1.2667,36.8146),
('Nairobi West Hospital','Hospital','Muhoho Ave, South C','+254203909000',-1.3106,36.8233),
('Karen Hospital','Hospital','Karen Rd, Nairobi','+254203883000',-1.3382,36.7139),
('Central Police Station','Police','University Way, Nairobi','999',-1.2833,36.8256),
('Goodlife Pharmacy Yaya','Pharmacy','Yaya Centre, Argwings Kodhek Rd','+254709831000',-1.2921,36.7853);
