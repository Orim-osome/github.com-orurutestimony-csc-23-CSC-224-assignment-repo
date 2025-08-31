CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  matric_no VARCHAR(50) NOT NULL UNIQUE,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  department VARCHAR(120) NULL,
);

INSERT INTO students (matric_no, first_name, last_name, email, department) 
VALUES('23/CSC/224', 'Testimony', 'Orim-osome', 'orurutestimony19@gmail.com', 'Computer Science'),
('23/CSC/224', 'Oruru', 'Testimony', 'oruruorimosome@gmail.com', 'Computer Science');
