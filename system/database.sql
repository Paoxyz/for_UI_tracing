CREATE DATABASE zppsu_ols;
USE zppsu_ols;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    pin VARCHAR(10) NOT NULL,
    full_name VARCHAR(100),
    course VARCHAR(100),
    section VARCHAR(50)
);

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    pin VARCHAR(10) NOT NULL,
    full_name VARCHAR(100),
    department VARCHAR(100)
);

-- Sample Accounts
INSERT INTO students (student_id, password, pin, full_name, course, section)
VALUES ('2025-001', 'student123', '1234', 'Juan Dela Cruz', 'BSIT', 'A1');

INSERT INTO teachers (username, password, pin, full_name, department)
VALUES ('teacher1', 'teach123', '5678', 'Mr. Santos', 'Information Technology');


CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT,
    title VARCHAR(255),
    message TEXT,
    date_posted TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50),
    subject VARCHAR(100),
    grade DECIMAL(5,2),
    teacher_id INT,
    date_recorded TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- For course enrollment
CREATE TABLE student_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    instructor VARCHAR(100),
    schedule VARCHAR(50),
    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

-- For progress tracking
CREATE TABLE student_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    course_name VARCHAR(100),
    progress_percent INT DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50),
    title VARCHAR(255),
    description TEXT,
    due_date DATE,
    status ENUM('Pending','Completed') DEFAULT 'Pending'
);

INSERT INTO tasks (student_id, title, description, due_date)
VALUES
('2025-001', 'Submit Project 1', 'Finish and submit your programming project.', '2025-11-05'),
('2025-001', 'Prepare for Midterm Exam', 'Review all lecture notes for IT101.', '2025-11-10');


CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id VARCHAR(50),
    receiver_id VARCHAR(50),
    message TEXT,
    sender_type ENUM('student', 'teacher'),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO messages (sender_id, receiver_id, message, sender_type)
VALUES
('2025-001', 'teacher1', 'Good morning sir!', 'student'),
('teacher1', '2025-001', 'Good morning! How can I help you?', 'teacher');

CREATE TABLE quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE quiz_questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255),
    option_b VARCHAR(255),
    option_c VARCHAR(255),
    option_d VARCHAR(255),
    correct_answer CHAR(1),
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id)
);


CREATE TABLE quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50),
    quiz_id INT,
    score DECIMAL(5,2),
    date_taken TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT NOT NULL,
    total_score INT NOT NULL,
    date_taken DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);


CREATE TABLE quiz_results (
    result_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    quiz_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    date_taken TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id)
);


CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id VARCHAR(50),
    receiver_id VARCHAR(50),
    sender_type ENUM('student','teacher'),
    message TEXT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(50),
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


--PAST AFTER PASTING THE TABLES ON TOP--

