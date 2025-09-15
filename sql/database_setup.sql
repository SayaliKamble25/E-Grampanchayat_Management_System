-- Create database
CREATE DATABASE IF NOT EXISTS grampanchayat_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE grampanchayat_db;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'operator') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Insert default admin user
INSERT INTO admin_users (username, password, full_name, email, role) 
VALUES ('admin', MD5('Admin@123'), 'सिस्टम प्रशासक', 'admin@grampanchayat.gov.in', 'admin');

-- Families table
CREATE TABLE IF NOT EXISTS families (
    id INT(11) NOT NULL AUTO_INCREMENT,
    family_head VARCHAR(100) NOT NULL,
    members TEXT,
    address TEXT NOT NULL,
    phone VARCHAR(15),
    aadhaar_numbers TEXT,
    active_status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_family_head (family_head),
    KEY idx_phone (phone),
    KEY idx_active_status (active_status)
);

-- Taxes table
CREATE TABLE IF NOT EXISTS taxes (
    id INT(11) NOT NULL AUTO_INCREMENT,
    family_id INT(11) NOT NULL,
    tax_type ENUM('house_tax', 'water_tax') NOT NULL,
    year INT(4) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    paid_status TINYINT(1) DEFAULT 0,
    paid_date TIMESTAMP NULL,
    payment_method VARCHAR(50),
    receipt_number VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE CASCADE,
    UNIQUE KEY unique_family_tax_year (family_id, tax_type, year),
    KEY idx_tax_type (tax_type),
    KEY idx_year (year),
    KEY idx_paid_status (paid_status)
);

-- Payment history table
CREATE TABLE IF NOT EXISTS payment_history (
    id INT(11) NOT NULL AUTO_INCREMENT,
    tax_id INT(11) NOT NULL,
    family_id INT(11) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_method VARCHAR(50),
    receipt_number VARCHAR(50),
    collected_by INT(11),
    notes TEXT,
    PRIMARY KEY (id),
    FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE CASCADE,
    FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE CASCADE,
    FOREIGN KEY (collected_by) REFERENCES admin_users(id),
    KEY idx_payment_date (payment_date),
    KEY idx_family_id (family_id)
);

-- Tax rates configuration table
CREATE TABLE IF NOT EXISTS tax_rates (
    id INT(11) NOT NULL AUTO_INCREMENT,
    tax_type ENUM('house_tax', 'water_tax') NOT NULL,
    year INT(4) NOT NULL,
    base_rate DECIMAL(10,2) NOT NULL,
    category VARCHAR(50),
    description TEXT,
    active_status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY unique_tax_year_category (tax_type, year, category),
    KEY idx_tax_type_year (tax_type, year)
);

-- Insert default tax rates for current year
INSERT INTO tax_rates (tax_type, year, base_rate, category, description) VALUES
('house_tax', 2024, 5000.00, 'standard', 'मानक घरपट्टी दर'),
('water_tax', 2024, 2000.00, 'standard', 'मानक पाणीपट्टी दर'),
('house_tax', 2023, 4500.00, 'standard', 'मानक घरपट्टी दर - 2023'),
('water_tax', 2023, 1800.00, 'standard', 'मानक पाणीपट्टी दर - 2023');

-- System settings table
CREATE TABLE IF NOT EXISTS system_settings (
    id INT(11) NOT NULL AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('grampanchayat_name', 'नमुना ग्रामपंचायत', 'string', 'ग्रामपंचायतीचे नाव'),
('taluka_name', 'नमुना तालुका', 'string', 'तालुक्याचे नाव'),
('district_name', 'नमुना जिल्हा', 'string', 'जिल्ह्याचे नाव'),
('state_name', 'महाराष्ट्र', 'string', 'राज्याचे नाव'),
('contact_phone', '02xx-xxxxxx', 'string', 'संपर्क फोन नंबर'),
('contact_email', 'info@grampanchayat.gov.in', 'string', 'संपर्क ईमेल'),
('financial_year', '2024-25', 'string', 'चालू आर्थिक वर्ष'),
('enable_sms_notifications', '0', 'boolean', 'SMS सूचना सुरू करा'),
('enable_email_notifications', '0', 'boolean', 'ईमेल सूचना सुरू करा');

-- Sample data for testing
INSERT INTO families (family_head, members, address, phone, aadhaar_numbers) VALUES
('रामचंद्र पाटील', '["सुनीता पाटील", "अनिल पाटील", "प्रिया पाटील"]', 'गल्ली नं. 1, मुख्य रस्ता, नमुना गाव', '9876543210', '["123456789012", "123456789013", "123456789014", "123456789015"]'),
('गोविंद शर्मा', '["गीता शर्मा", "राहुल शर्मा"]', 'गल्ली नं. 2, शाळेजवळ, नमुना गाव', '9876543211', '["123456789016", "123456789017", "123456789018"]'),
('श्रीकांत देशमुख', '["मंगला देशमुख", "सुरेश देशमुख", "सुषमा देशमुख", "विकास देशमुख"]', 'गल्ली नं. 3, मंदिराजवळ, नमुना गाव', '9876543212', '["123456789019", "123456789020", "123456789021", "123456789022", "123456789023"]');

-- Create indexes for better performance
CREATE INDEX idx_families_created_at ON families(created_at);
CREATE INDEX idx_taxes_created_at ON taxes(created_at);
CREATE INDEX idx_payment_history_payment_date ON payment_history(payment_date);

-- Views for easy reporting
CREATE VIEW v_family_summary AS
SELECT 
    f.id,
    f.family_head,
    f.address,
    f.phone,
    JSON_LENGTH(f.members) + 1 as total_members,
    COUNT(t.id) as total_taxes,
    SUM(CASE WHEN t.paid_status = 1 THEN t.amount ELSE 0 END) as paid_amount,
    SUM(CASE WHEN t.paid_status = 0 THEN t.amount ELSE 0 END) as pending_amount,
    f.created_at
FROM families f
LEFT JOIN taxes t ON f.id = t.family_id
WHERE f.active_status = 1
GROUP BY f.id;

CREATE VIEW v_tax_summary AS
SELECT 
    t.year,
    t.tax_type,
    COUNT(*) as total_records,
    SUM(t.amount) as total_amount,
    SUM(CASE WHEN t.paid_status = 1 THEN 1 ELSE 0 END) as paid_count,
    SUM(CASE WHEN t.paid_status = 1 THEN t.amount ELSE 0 END) as paid_amount,
    SUM(CASE WHEN t.paid_status = 0 THEN 1 ELSE 0 END) as pending_count,
    SUM(CASE WHEN t.paid_status = 0 THEN t.amount ELSE 0 END) as pending_amount
FROM taxes t
GROUP BY t.year, t.tax_type
ORDER BY t.year DESC, t.tax_type;

-- Stored procedures for common operations
DELIMITER //

CREATE PROCEDURE GetDashboardStats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM families WHERE active_status = 1) as total_families,
        (SELECT COALESCE(SUM(amount), 0) FROM taxes WHERE tax_type = 'house_tax') as total_house_tax,
        (SELECT COALESCE(SUM(amount), 0) FROM taxes WHERE tax_type = 'house_tax' AND paid_status = 1) as paid_house_tax,
        (SELECT COALESCE(SUM(amount), 0) FROM taxes WHERE tax_type = 'water_tax') as total_water_tax,
        (SELECT COALESCE(SUM(amount), 0) FROM taxes WHERE tax_type = 'water_tax' AND paid_status = 1) as paid_water_tax;
END //

CREATE PROCEDURE GenerateTaxesForYear(IN target_year INT)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE family_id INT;
    DECLARE house_rate DECIMAL(10,2);
    DECLARE water_rate DECIMAL(10,2);
    
    DECLARE family_cursor CURSOR FOR 
        SELECT id FROM families WHERE active_status = 1;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    -- Get tax rates for the year
    SELECT base_rate INTO house_rate 
    FROM tax_rates 
    WHERE tax_type = 'house_tax' AND year = target_year AND category = 'standard'
    LIMIT 1;
    
    SELECT base_rate INTO water_rate 
    FROM tax_rates 
    WHERE tax_type = 'water_tax' AND year = target_year AND category = 'standard'
    LIMIT 1;
    
    -- Set default rates if not found
    IF house_rate IS NULL THEN SET house_rate = 5000.00; END IF;
    IF water_rate IS NULL THEN SET water_rate = 2000.00; END IF;
    
    OPEN family_cursor;
    
    read_loop: LOOP
        FETCH family_cursor INTO family_id;
        IF done THEN LEAVE read_loop; END IF;
        
        -- Insert house tax if not exists
        INSERT IGNORE INTO taxes (family_id, tax_type, year, amount) 
        VALUES (family_id, 'house_tax', target_year, house_rate);
        
        -- Insert water tax if not exists
        INSERT IGNORE INTO taxes (family_id, tax_type, year, amount) 
        VALUES (family_id, 'water_tax', target_year, water_rate);
        
    END LOOP;
    
    CLOSE family_cursor;
END //

DELIMITER ;