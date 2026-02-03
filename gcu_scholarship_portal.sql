CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100)
);

INSERT INTO admins VALUES
(1,'admin','$2y$10$Rm5D9Pjlv0Xo5jFgnAwT8e.2ts/3xo9Zy3Zq5o1WaSTN05P5oPZgO','admin@gcuh.edu.pk');

-- ================= STUDENTS =================

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    reg_number VARCHAR(30) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    contact_email VARCHAR(100) UNIQUE,
    department VARCHAR(50)
);

-- ================= SCHOLARSHIPS =================

CREATE TABLE scholarships (
    sch_id INT AUTO_INCREMENT PRIMARY KEY,
    sch_name VARCHAR(100) NOT NULL,
    sch_type ENUM('Need','Merit') NOT NULL,
    description TEXT,
    criteria TEXT,
    percent_funded DECIMAL(5,2)
);

-- ================= APPLICATION FORM =================

CREATE TABLE application (
    sno INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,

    name VARCHAR(50),
    father_name VARCHAR(50),
    cnic_number VARCHAR(25),
    phone_no VARCHAR(20),
    age TINYINT,

    domicile VARCHAR(100),
    marital_status VARCHAR(20),
    gender VARCHAR(10),
    address VARCHAR(150),

    matric_degree VARCHAR(20),
    matric_board VARCHAR(30),
    matric_year VARCHAR(10),
    matric_marks INT,
    matric_total INT,
    matric_grade VARCHAR(10),

    inter_degree VARCHAR(30),
    inter_board VARCHAR(30),
    inter_year VARCHAR(10),
    inter_marks INT,
    inter_total INT,
    inter_grade VARCHAR(10),

    cnic_bform VARCHAR(255),
    domicile_file VARCHAR(255),
    matric_certificate VARCHAR(255),
    inter_certificate VARCHAR(255),
    image VARCHAR(255),
    father_cnic VARCHAR(255),

    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',

    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

-- ================= APPLICATIONS =================

CREATE TABLE applications (
    app_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    sch_id INT,

    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    date_submitted DATETIME DEFAULT CURRENT_TIMESTAMP,
    supporting_docs VARCHAR(255),

    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (sch_id) REFERENCES scholarships(sch_id)
);

-- ================= GRADES =================

CREATE TABLE grades (
    grade_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,

    semester VARCHAR(20),
    course_code VARCHAR(20),
    gpa DECIMAL(3,2),
    merit_position INT,

    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

-- ================= LOGIN / SIGNUP =================

CREATE TABLE login_signupdb (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    roll_number VARCHAR(30) UNIQUE,
    cnic_number VARCHAR(30),
    email VARCHAR(100),
    password_hash VARCHAR(255)
);