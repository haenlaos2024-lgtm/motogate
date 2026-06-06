-- Create table vehicle_brands
CREATE TABLE IF NOT EXISTS vehicle_brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert mockup data
INSERT INTO vehicle_brands (name, status) VALUES 
('TOYOTA', 'active'),
('HONDA', 'active'),
('MAZDA', 'active'),
('MITSUBISHI', 'active'),
('ISUZU', 'active'),
('FORD', 'active'),
('HYUNDAI', 'active'),
('KIA', 'active'),
('NISSAN', 'active'),
('SUZUKI', 'active');
