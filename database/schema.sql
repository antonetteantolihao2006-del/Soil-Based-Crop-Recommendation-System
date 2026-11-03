CREATE DATABASE IF NOT EXISTS soil_farm_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE soil_farm_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Admin','Farmer') NOT NULL DEFAULT 'Farmer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE soil_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    description TEXT NULL
);

CREATE TABLE crops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE crop_requirements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crop_id INT NOT NULL,
    ideal_ph_min DECIMAL(4,2) NULL,
    ideal_ph_max DECIMAL(4,2) NULL,
    moisture_min DECIMAL(6,2) NULL,
    moisture_max DECIMAL(6,2) NULL,
    nitrogen_min DECIMAL(8,2) NULL,
    nitrogen_max DECIMAL(8,2) NULL,
    phosphorus_min DECIMAL(8,2) NULL,
    phosphorus_max DECIMAL(8,2) NULL,
    potassium_min DECIMAL(8,2) NULL,
    potassium_max DECIMAL(8,2) NULL,
    FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE CASCADE
);

CREATE TABLE trees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tree_requirements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tree_id INT NOT NULL,
    ideal_ph_min DECIMAL(4,2) NULL,
    ideal_ph_max DECIMAL(4,2) NULL,
    moisture_min DECIMAL(6,2) NULL,
    moisture_max DECIMAL(6,2) NULL,
    nitrogen_min DECIMAL(8,2) NULL,
    nitrogen_max DECIMAL(8,2) NULL,
    phosphorus_min DECIMAL(8,2) NULL,
    phosphorus_max DECIMAL(8,2) NULL,
    potassium_min DECIMAL(8,2) NULL,
    potassium_max DECIMAL(8,2) NULL,
    FOREIGN KEY (tree_id) REFERENCES trees(id) ON DELETE CASCADE
);

CREATE TABLE soil_analyses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    soil_type_id INT NOT NULL,
    analysis_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    location VARCHAR(180) NULL,
    ph_level DECIMAL(4,2) NOT NULL,
    moisture DECIMAL(6,2) NOT NULL,
    nitrogen DECIMAL(8,2) NOT NULL,
    phosphorus DECIMAL(8,2) NOT NULL,
    potassium DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (soil_type_id) REFERENCES soil_types(id)
);

CREATE TABLE recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    soil_analysis_id INT NOT NULL,
    item_type ENUM('Crop','Tree') NOT NULL,
    crop_id INT NULL,
    tree_id INT NULL,
    suitability_score DECIMAL(5,2) NOT NULL,
    suitability_label ENUM('Suitable','Moderately Suitable','Not Suitable') NOT NULL,
    explanation TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (soil_analysis_id) REFERENCES soil_analyses(id) ON DELETE CASCADE,
    FOREIGN KEY (crop_id) REFERENCES crops(id) ON DELETE SET NULL,
    FOREIGN KEY (tree_id) REFERENCES trees(id) ON DELETE SET NULL
);

INSERT IGNORE INTO soil_types (name, description) VALUES
('Clay', 'Fine-textured soil that can retain water.'),
('Sandy', 'Coarse-textured soil with fast drainage.'),
('Loamy', 'A balanced mixture of sand, silt, and clay.'),
('Silty', 'Fine soil that generally holds moisture.'),
('Peaty', 'Organic-rich soil that can retain substantial moisture.'),
('Chalky', 'Alkaline soil containing calcium carbonate.');
