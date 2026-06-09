-- ══════════════════════════════════════════════════════════
--  MediFlow HMS — Database Setup Script
--  Run this once before launching the system
-- ══════════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS hospital_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hospital_db;

-- Patients
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    emergency_contact VARCHAR(150),
    emergency_phone VARCHAR(20),
    blood_group VARCHAR(5),
    allergies TEXT,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_emergency TINYINT(1) DEFAULT 0,
    INDEX idx_patient_id (patient_id),
    INDEX idx_name (full_name),
    INDEX idx_phone (phone)
) ENGINE=InnoDB;

-- Triage
CREATE TABLE IF NOT EXISTS triage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(20) NOT NULL,
    weight DECIMAL(5,2),
    height DECIMAL(5,2),
    blood_pressure VARCHAR(20),
    temperature DECIMAL(4,1),
    pulse_rate INT,
    oxygen_saturation INT,
    chief_complaint TEXT NOT NULL,
    triage_level ENUM('Emergency','Urgent','Semi-Urgent','Non-Urgent') NOT NULL,
    triage_notes TEXT,
    triage_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Consultations
CREATE TABLE IF NOT EXISTS consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(20) NOT NULL,
    doctor_name VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL,
    diagnosis TEXT NOT NULL,
    prescription TEXT,
    referral ENUM('None','Laboratory','Pharmacy','Specialist','Admit') DEFAULT 'None',
    consultation_notes TEXT,
    follow_up_date DATE,
    consultation_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Laboratory
CREATE TABLE IF NOT EXISTS laboratory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(20) NOT NULL,
    test_name VARCHAR(200) NOT NULL,
    test_type VARCHAR(100),
    results TEXT,
    status ENUM('Pending','In Progress','Completed') DEFAULT 'Pending',
    requested_by VARCHAR(150),
    requested_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    completed_time DATETIME,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Pharmacy
CREATE TABLE IF NOT EXISTS pharmacy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(20) NOT NULL,
    medication VARCHAR(200) NOT NULL,
    dosage VARCHAR(100),
    frequency VARCHAR(100),
    duration VARCHAR(100),
    quantity INT DEFAULT 1,
    status ENUM('Pending','Dispensed') DEFAULT 'Pending',
    prescribed_by VARCHAR(150),
    prescribed_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    dispensed_time DATETIME,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE
) ENGINE=InnoDB;

SELECT 'MediFlow HMS database created successfully!' AS Message;
