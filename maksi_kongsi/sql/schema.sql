-- sql/schema.sql
-- bayi: "ini yang bikin database dan tabel"
CREATE DATABASE IF NOT EXISTS maksi_kongsi CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE maksi_kongsi;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY, -- bayi: "id unik buat tiap user"
  username VARCHAR(100) NOT NULL UNIQUE, -- bayi: "nama login yang unik"
  password VARCHAR(255) NOT NULL, -- bayi: "sandi yang disimpan aman (hash)"
  role ENUM('admin','user') NOT NULL DEFAULT 'user', -- bayi: "peran user"
  fullname VARCHAR(255) DEFAULT '', -- bayi: "nama lengkap"
  email VARCHAR(255) DEFAULT '', -- bayi: "email"
  phone VARCHAR(50) DEFAULT '', -- bayi: "telepon"
  student_id VARCHAR(50) DEFAULT '', -- bayi: "nomor mahasiswa"
  bio TEXT DEFAULT '', -- bayi: "deskripsi singkat"
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) DEFAULT '',
  description TEXT,
  file_path VARCHAR(255) DEFAULT '',
  stage ENUM('submitted','in_progress','review','completed') DEFAULT 'submitted',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS project_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  old_stage VARCHAR(50),
  new_stage VARCHAR(50),
  note TEXT,
  changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Note: no admin user inserted here. Use tools/create_admin.php to create admin via PHP password hashing.
