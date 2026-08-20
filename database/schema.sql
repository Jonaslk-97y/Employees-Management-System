-- ============================================================
-- Employee Management System - Database Schema
-- Import this file in phpMyAdmin (or run via MySQL CLI)
-- ============================================================

CREATE DATABASE IF NOT EXISTS nsa_employee_management_system
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE nsa_employee_management_system;

DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS departments;

CREATE TABLE departments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE employees (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    position VARCHAR(120) NOT NULL,
    department_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_employee_department FOREIGN KEY (department_id) REFERENCES departments(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE INDEX idx_employee_name ON employees(name);
CREATE INDEX idx_employee_department ON employees(department_id);

INSERT INTO departments (name, description) VALUES
('Economic Statistics', 'National accounts, prices and economic indicators'),
('Social Statistics', 'Population, labour and social development data'),
('Information Technology', 'Systems, infrastructure and data services'),
('Corporate Services', 'Finance, human resources and administration');

INSERT INTO employees (name, email, position, department_id) VALUES
('Amutenya Shilongo', 'amutenya.shilongo@nsa.org.na', 'Senior Statistician', 1),
('Selma Ndeitunga', 'selma.ndeitunga@nsa.org.na', 'Data Analyst', 2),
('Petrus Hamutenya', 'petrus.hamutenya@nsa.org.na', 'Systems Administrator', 3);
