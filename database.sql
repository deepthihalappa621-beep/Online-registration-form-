
CREATE DATABASE college_registration;

USE college_registration;

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    usn VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    department VARCHAR(80) NOT NULL,
    semester INT NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(80) NOT NULL,
    state VARCHAR(80) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    guardian_name VARCHAR(100) NOT NULL,
    guardian_phone VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

