-- Cloud-ready schema for PrepPanda (import directly into your host's assigned MySQL database).
-- Select your database first in phpMyAdmin or MySQL Workbench, then run this script.

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('student','teacher') NOT NULL,
 group_id INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `groups` (
 id INT AUTO_INCREMENT PRIMARY KEY,
 teacher_id INT NOT NULL,
 group_code VARCHAR(20) NOT NULL UNIQUE,
 group_name VARCHAR(190) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tasks (
 id INT AUTO_INCREMENT PRIMARY KEY,
 teacher_id INT NOT NULL,
 student_id INT NULL,
 group_id INT NOT NULL,
 title VARCHAR(190) NOT NULL,
 description TEXT,
 subject VARCHAR(120) NULL,
 due_date DATE NULL,
 completed_file VARCHAR(255) NULL,
 submitted_at DATETIME NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'pending',
 feedback TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (group_id) REFERENCES `groups`(id) ON DELETE CASCADE,
 FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 teacher_id INT NOT NULL,
 group_id INT NOT NULL,
 title VARCHAR(190) NOT NULL,
 description TEXT,
 file_path VARCHAR(255) NOT NULL,
 uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (group_id) REFERENCES `groups`(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS task_submissions (
 id INT AUTO_INCREMENT PRIMARY KEY,
 task_id INT NOT NULL,
 student_id INT NOT NULL,
 file_path VARCHAR(255) NOT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'completed',
 feedback TEXT NULL,
 submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
 FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS timetable (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 day ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
 subject VARCHAR(120) NOT NULL,
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
