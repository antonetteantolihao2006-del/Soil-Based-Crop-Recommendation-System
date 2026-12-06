USE soil_farm_system;

-- Add testing provenance to existing soil records without deleting old data.
ALTER TABLE soil_analyses MODIFY nitrogen DECIMAL(10,3) NULL, MODIFY phosphorus DECIMAL(10,3) NULL, MODIFY potassium DECIMAL(10,3) NULL, MODIFY moisture DECIMAL(7,3) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS test_type ENUM('Laboratory','STK') NOT NULL DEFAULT 'Laboratory';
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS ph_method VARCHAR(80) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS nutrient_method VARCHAR(80) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS nutrient_unit VARCHAR(40) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS moisture_method VARCHAR(100) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS sample_date DATE NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS n_class ENUM('Low','Medium','High') NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS p_class ENUM('Low','Medium','High') NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS k_class ENUM('Low','Medium','High') NULL;

CREATE TABLE IF NOT EXISTS research_sources (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(255) NOT NULL,
 authors VARCHAR(255) NULL,
 publication_year SMALLINT NULL,
 publisher VARCHAR(180) NULL,
 doi_or_url VARCHAR(500) NULL,
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS plants (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 plant_type ENUM('Crop','Tree') NOT NULL,
 scientific_name VARCHAR(180) NULL,
 description TEXT NULL,
 climate_notes TEXT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_plant_name_type(name,plant_type)
);
CREATE TABLE IF NOT EXISTS plant_criteria (
 id INT AUTO_INCREMENT PRIMARY KEY,
 plant_id INT NOT NULL,
 parameter ENUM('ph','moisture','nitrogen','phosphorus','potassium') NOT NULL,
 input_type ENUM('numeric','category') NOT NULL DEFAULT 'numeric',
 method_key VARCHAR(100) NOT NULL,
 unit VARCHAR(40) NULL,
 min_value DECIMAL(12,4) NULL,
 max_value DECIMAL(12,4) NULL,
 min_class TINYINT NULL,
 max_class TINYINT NULL,
 evidence_note TEXT NOT NULL,
 source_id INT NOT NULL,
 FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE,
 FOREIGN KEY (source_id) REFERENCES research_sources(id),
 INDEX idx_criteria_match(plant_id,parameter,method_key)
);
CREATE TABLE IF NOT EXISTS analysis_matches (
 id INT AUTO_INCREMENT PRIMARY KEY,
 soil_analysis_id INT NOT NULL,
 plant_id INT NOT NULL,
 score DECIMAL(5,2) NOT NULL,
 classification ENUM('Highly suitable','Moderately suitable','Low suitability','Insufficient data') NOT NULL,
 matched_count TINYINT NOT NULL DEFAULT 0,
 evaluated_count TINYINT NOT NULL DEFAULT 0,
 explanation TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (soil_analysis_id) REFERENCES soil_analyses(id) ON DELETE CASCADE,
 FOREIGN KEY (plant_id) REFERENCES plants(id) ON DELETE CASCADE,
 UNIQUE KEY uq_analysis_plant(soil_analysis_id,plant_id)
);
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS nitrogen_method VARCHAR(100) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS phosphorus_method VARCHAR(100) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS potassium_method VARCHAR(100) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS nitrogen_unit VARCHAR(40) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS phosphorus_unit VARCHAR(40) NULL;
ALTER TABLE soil_analyses ADD COLUMN IF NOT EXISTS potassium_unit VARCHAR(40) NULL;

-- Separate fertilizer recommendations from soil suitability criteria.
CREATE TABLE IF NOT EXISTS plant_fertilizer_recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_id INT NOT NULL,

    nutrient ENUM('Nitrogen','Phosphorus','Potassium') NOT NULL,

    min_rate DECIMAL(12,4) NULL,
    max_rate DECIMAL(12,4) NULL,
    rate_unit VARCHAR(40) NOT NULL,

    application_timing TEXT NULL,
    conditions TEXT NULL,
    evidence_note TEXT NOT NULL,

    source_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (plant_id)
        REFERENCES plants(id)
        ON DELETE CASCADE,

    FOREIGN KEY (source_id)
        REFERENCES research_sources(id),

    INDEX idx_fertilizer_plant (plant_id, nutrient)
);
