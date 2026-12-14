CREATE DATABASE IF NOT EXISTS raices CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE raices;
CREATE TABLE IF NOT EXISTS lots (
 code VARCHAR(40) PRIMARY KEY, region VARCHAR(100) NOT NULL, community VARCHAR(180) NOT NULL, origin VARCHAR(100) NOT NULL, production_date DATE NOT NULL, process VARCHAR(250) NOT NULL, impact VARCHAR(300) NOT NULL, lat DECIMAL(9,6) NOT NULL, lon DECIMAL(9,6) NOT NULL
);
CREATE TABLE IF NOT EXISTS stories (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(60) NOT NULL, occasion VARCHAR(50) NOT NULL, story VARCHAR(500) NOT NULL, status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(status,created_at)
);
INSERT IGNORE INTO lots VALUES
('RA-CH-001','Chiapas, México','Comunidad cacaotera del Soconusco (referencia)','Soconusco','2026-11-10','Fermentación, secado y elaboración (ejemplo)','Propuesta de compra directa y precio acordado; impacto pendiente de verificar.',14.900000,-92.250000),
('RA-TA-002','Tabasco, México','Comunidad cacaotera de Comalcalco (referencia)','Comalcalco','2026-11-18','Fermentación, secado y elaboración (ejemplo)','Propuesta de trazabilidad y reconocimiento al productor; impacto pendiente de verificar.',18.270000,-93.200000);
