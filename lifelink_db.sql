-- =============================================
-- LifeLink Blood Bank - Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS lifelink_db;
USE lifelink_db;

-- DONORS TABLE
CREATE TABLE IF NOT EXISTS donors (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    phone       VARCHAR(15) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    gender      VARCHAR(10),
    dob         DATE,
    age         INT,
    blood_group VARCHAR(5) NOT NULL,
    available_time VARCHAR(20),
    weight      INT,
    feedback    TEXT,
    id_proof    VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- BLOOD REQUESTS TABLE (Emergency)
CREATE TABLE IF NOT EXISTS blood_requests (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    patient_name  VARCHAR(100) NOT NULL,
    blood_group   VARCHAR(5) NOT NULL,
    units         INT NOT NULL,
    required_date DATE NOT NULL,
    hospital_name VARCHAR(150) NOT NULL,
    city          VARCHAR(100) NOT NULL,
    phone         VARCHAR(15) NOT NULL,
    urgency       VARCHAR(20),
    message       TEXT,
    status        VARCHAR(20) DEFAULT 'Pending',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- BLOOD SEARCH TABLE
CREATE TABLE IF NOT EXISTS blood_searches (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    blood_group   VARCHAR(5) NOT NULL,
    units         INT NOT NULL,
    state         VARCHAR(100) NOT NULL,
    city          VARCHAR(100) NOT NULL,
    required_date DATE,
    urgency       VARCHAR(20),
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ADMINS TABLE
CREATE TABLE IF NOT EXISTS admins (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin (password: admin123)
INSERT IGNORE INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
