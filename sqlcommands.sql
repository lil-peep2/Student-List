CREATE DATABASE school_db;
	
CREATE TABLE students(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL, 
    email VARCHAR(150),
    course VARCHAR(50)
);

INSERT INTO students(name, email, course)
VALUES ("Krixa", "123@gmail.com", "Full Stack"),
("Evan", "evan@gmail.com", "Full Stack"),
("Srija", "srija@gmail.com", "Concept of AI"),
("Aayushma", "aayu89@gmail.com", "Concept of AI"),
("Sam", "Sam34@gmail.com", "Object Oriented"),
("Sabin", "Sabin@gmail.com", "Object Oriented");