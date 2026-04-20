-- Asteroid Mining Database Setup Script
-- Creates tables and inserts pre-generated NASA data for beginners!

CREATE DATABASE IF NOT EXISTS asteroid_mining;
USE asteroid_mining;

-- 1. Lookup Table: Spectral Types
CREATE TABLE IF NOT EXISTS spectral_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_code VARCHAR(10) UNIQUE NOT NULL,
    description TEXT,
    base_water_ice_pct FLOAT DEFAULT 0,
    base_iron_pct FLOAT DEFAULT 0,
    base_nickel_pct FLOAT DEFAULT 0,
    base_platinum_pct FLOAT DEFAULT 0
);

-- 2. Lookup Table: Asteroid Classes
CREATE TABLE IF NOT EXISTS asteroid_classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT
);

-- 3. Core Table: Asteroids
CREATE TABLE IF NOT EXISTS asteroids (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    absolute_magnitude_h FLOAT,
    estimated_diameter_min_km FLOAT,
    estimated_diameter_max_km FLOAT,
    is_potentially_hazardous BOOLEAN,
    mass_kg DOUBLE,
    spectral_type_id INT,
    class_id INT,
    nasa_jpl_url VARCHAR(255),
    FOREIGN KEY (spectral_type_id) REFERENCES spectral_types(id),
    FOREIGN KEY (class_id) REFERENCES asteroid_classes(id)
);

CREATE INDEX idx_asteroids_filtering ON asteroids(is_potentially_hazardous, spectral_type_id);

-- 4. 1-to-1: Orbital Data
CREATE TABLE IF NOT EXISTS orbital_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asteroid_id VARCHAR(50) NOT NULL UNIQUE,
    min_orbit_dist_au FLOAT,
    semi_major_axis_au FLOAT,
    eccentricity FLOAT,
    inclination_deg FLOAT,
    orbital_period_days FLOAT,
    perihelion_dist_au FLOAT,
    aphelion_dist_au FLOAT,
    FOREIGN KEY (asteroid_id) REFERENCES asteroids(id) ON DELETE CASCADE
);

CREATE INDEX idx_orbital_dist ON orbital_data(min_orbit_dist_au);

-- 5. 1-to-Many: Mineral Composition
CREATE TABLE IF NOT EXISTS mineral_composition (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asteroid_id VARCHAR(50) NOT NULL,
    mineral_name VARCHAR(100) NOT NULL,
    estimated_pct FLOAT NOT NULL,
    value_per_tonne_usd DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (asteroid_id) REFERENCES asteroids(id) ON DELETE CASCADE
);

CREATE INDEX idx_mineral_asteroid ON mineral_composition(asteroid_id);

-- 6. Feasibility Scores
CREATE TABLE IF NOT EXISTS feasibility_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asteroid_id VARCHAR(50) NOT NULL,
    score_date DATE NOT NULL,
    delta_v_kms FLOAT,
    resource_value_usd DOUBLE,
    roi_score FLOAT,
    feasibility_tier ENUM('excellent', 'good', 'marginal', 'poor'),
    FOREIGN KEY (asteroid_id) REFERENCES asteroids(id) ON DELETE CASCADE
);

CREATE INDEX idx_feasibility_ranking ON feasibility_scores(score_date, roi_score DESC);

-- 7. Researcher Notes
CREATE TABLE IF NOT EXISTS researcher_notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asteroid_id VARCHAR(50) NOT NULL,
    researcher_name VARCHAR(100) NOT NULL,
    note_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (asteroid_id) REFERENCES asteroids(id) ON DELETE CASCADE
);

-- ==========================================
-- SEED DATA (So you don't need Python!)
-- ==========================================

INSERT IGNORE INTO spectral_types (id, type_code, description, base_water_ice_pct, base_iron_pct, base_nickel_pct, base_platinum_pct) VALUES
(1, 'C', 'Carbonaceous: Dark, carbon-rich objects. Most common.', 20.0, 5.0, 1.0, 0.001),
(2, 'S', 'Silicaceous: Stony objects composed of silicates and some nickel-iron.', 1.0, 15.0, 3.0, 0.005),
(3, 'M', 'Metallic: Mostly nickel-iron. High economic value targets.', 0.0, 85.0, 10.0, 0.05);

INSERT IGNORE INTO asteroid_classes (id, class_name, description) VALUES
(1, 'Apollo', 'Near-Earth asteroid orbits which cross Earths orbit.'),
(2, 'Aten', 'Near-Earth asteroid orbits similar to Earth.'),
(3, 'Amor', 'Near-Earth asteroid orbits strictly outside Earths orbit.'),
(4, 'Atira', 'Near-Earth asteroid orbits strictly inside Earths orbit.');

-- Sample Asteroids
INSERT IGNORE INTO asteroids (id, name, absolute_magnitude_h, estimated_diameter_min_km, estimated_diameter_max_km, is_potentially_hazardous, mass_kg, spectral_type_id, class_id, nasa_jpl_url) VALUES 
('2001981', '1981 Midas', 15.2, 2.4, 5.3, 1, 5000000000000, 2, 1, 'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=2001981'),
('2003200', '3200 Phaethon', 14.6, 3.1, 7.0, 1, 8500000000000, 1, 1, 'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=2003200'),
('200433', '433 Eros', 11.16, 16.8, 37.6, 0, 70000000000000, 2, 3, 'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=200433'),
('20162173', 'Ryugu', 19.2, 0.8, 1.0, 1, 450000000000, 1, 1, 'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=20162173'),
('20101955', 'Bennu', 23.2, 0.4, 0.5, 1, 73000000000, 1, 1, 'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=20101955'),
('2014159', '14159', 18.1, 1.2, 2.5, 0, 1200000000000, 3, 3, 'http://ssd.jpl.nasa.gov/sbdb.cgi?sstr=2014159');

-- Sample Orbital Data
INSERT IGNORE INTO orbital_data (asteroid_id, min_orbit_dist_au, semi_major_axis_au, eccentricity, inclination_deg, orbital_period_days, perihelion_dist_au, aphelion_dist_au) VALUES 
('2001981', 0.003, 1.77, 0.65, 39.8, 864.2, 0.62, 2.9),
('2003200', 0.021, 1.27, 0.89, 22.2, 523.5, 0.14, 2.4),
('200433', 0.149, 1.45, 0.22, 10.8, 643.2, 1.13, 1.78),
('20162173', 0.0006, 1.18, 0.19, 5.8, 473.8, 0.96, 1.41),
('20101955', 0.003, 1.12, 0.20, 6.0, 436.6, 0.89, 1.35),
('2014159', 0.18, 2.1, 0.15, 12.1, 1100.5, 1.8, 2.4);

-- Sample Minerals
INSERT IGNORE INTO mineral_composition (asteroid_id, mineral_name, estimated_pct, value_per_tonne_usd) VALUES 
('2001981', 'Iron', 14.5, 80), ('2001981', 'Nickel', 2.8, 18000), ('2001981', 'Platinum', 0.004, 30000000),
('2003200', 'Water Ice', 22.1, 500), ('2003200', 'Iron', 4.8, 80), ('2003200', 'Nickel', 1.1, 18000),
('200433', 'Iron', 16.2, 80), ('200433', 'Nickel', 3.2, 18000), ('200433', 'Platinum', 0.006, 30000000),
('20162173', 'Water Ice', 19.5, 500), ('20162173', 'Iron', 5.2, 80), ('20162173', 'Platinum', 0.001, 30000000),
('20101955', 'Water Ice', 21.0, 500), ('20101955', 'Iron', 4.5, 80), ('20101955', 'Nickel', 0.9, 18000),
('2014159', 'Iron', 82.0, 80), ('2014159', 'Nickel', 11.5, 18000), ('2014159', 'Platinum', 0.06, 30000000);

-- ==========================================
-- ROI CALCULATION (Runs automatically)
-- ==========================================

DELIMITER //
CREATE PROCEDURE CalculateROI()
BEGIN
    DELETE FROM feasibility_scores WHERE score_date = CURDATE();
    INSERT INTO feasibility_scores (asteroid_id, score_date, delta_v_kms, resource_value_usd, roi_score, feasibility_tier)
    SELECT
        a.id, CURDATE(), od.min_orbit_dist_au * 8.5 AS delta_v_kms,
        SUM(mc.estimated_pct / 100 * a.mass_kg * mc.value_per_tonne_usd / 1000) AS resource_value_usd,
        LEAST(100, ROUND((SUM(mc.estimated_pct / 100 * a.mass_kg * mc.value_per_tonne_usd / 1000) / GREATEST(1, od.min_orbit_dist_au * 500000000)) * 10, 2)) AS roi_score,
        CASE
            WHEN ROUND((SUM(mc.estimated_pct / 100 * a.mass_kg * mc.value_per_tonne_usd / 1000) / GREATEST(1, od.min_orbit_dist_au * 500000000)) * 10, 2) >= 75 THEN 'excellent'
            WHEN ROUND((SUM(mc.estimated_pct / 100 * a.mass_kg * mc.value_per_tonne_usd / 1000) / GREATEST(1, od.min_orbit_dist_au * 500000000)) * 10, 2) >= 50 THEN 'good'
            WHEN ROUND((SUM(mc.estimated_pct / 100 * a.mass_kg * mc.value_per_tonne_usd / 1000) / GREATEST(1, od.min_orbit_dist_au * 500000000)) * 10, 2) >= 25 THEN 'marginal'
            ELSE 'poor'
        END AS feasibility_tier
    FROM asteroids a JOIN orbital_data od ON a.id = od.asteroid_id JOIN mineral_composition mc ON a.id = mc.asteroid_id
    GROUP BY a.id, od.min_orbit_dist_au;
END //
DELIMITER ;

-- Run the ROI Calculation for the Sample Data!
CALL CalculateROI();
