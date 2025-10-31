-- HoPE Beneficiaries and Tranche Payment Management System
-- MySQL Database Schema
-- Created: 2024

SET FOREIGN_KEY_CHECKS = 0;
DROP DATABASE IF EXISTS hope_beneficiaries;
CREATE DATABASE hope_beneficiaries CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hope_beneficiaries;

-- =====================================================
-- USER MANAGEMENT TABLES
-- =====================================================

-- Users table for authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'StandardUser') NOT NULL DEFAULT 'StandardUser',
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    password_reset_token VARCHAR(255) NULL,
    password_reset_expires TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_active (is_active)
);

-- User sessions table
CREATE TABLE user_sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_expires (expires_at)
);

-- =====================================================
-- BENEFICIARIES MAIN TABLE
-- =====================================================

CREATE TABLE beneficiaries (
    -- Primary identification
    nidhh VARCHAR(50) PRIMARY KEY,
    
    -- Location information
    State VARCHAR(100) NOT NULL,
    LGA VARCHAR(100) NOT NULL,
    Ward VARCHAR(100) NOT NULL,
    Community VARCHAR(100) NOT NULL,
    
    -- Household information
    HouseHoldNo VARCHAR(50),
    HAddress TEXT,
    
    -- Payment status and totals
    TrancheStatus ENUM('NotStarted', 'Partial', 'Completed') DEFAULT 'NotStarted',
    TotalAmount DECIMAL(15,2) DEFAULT 0.00,
    
    -- First Tranche Information
    FirstTrancheRecipient VARCHAR(100),
    FirstTrancheAccountNumber VARCHAR(50),
    FirstTrancheBankName VARCHAR(100),
    FirstTranchePaymentDate DATE NULL,
    FirstTranchePhone VARCHAR(20),
    FirstTrancheGender ENUM('Male', 'Female', 'Other', 'Unknown'),
    FirstTrancheAge INT CHECK (FirstTrancheAge >= 0 AND FirstTrancheAge <= 120),
    FirstTrancheIDType VARCHAR(50),
    FirstTrancheAmount DECIMAL(15,2) DEFAULT 0.00,
    
    -- Second Tranche Information
    SecondTrancheRecipient VARCHAR(100),
    SecondTrancheAccountNumber VARCHAR(50),
    SecondTrancheBankName VARCHAR(100),
    SecondTranchePaymentDate DATE NULL,
    SecondTranchePhone VARCHAR(20),
    SecondTrancheGender ENUM('Male', 'Female', 'Other', 'Unknown'),
    SecondTrancheAge INT CHECK (SecondTrancheAge >= 0 AND SecondTrancheAge <= 120),
    SecondTrancheIDType VARCHAR(50),
    SecondTrancheAmount DECIMAL(15,2) DEFAULT 0.00,
    
    -- Third Tranche Information
    ThirdTrancheRecipient VARCHAR(100),
    ThirdTrancheAccountNumber VARCHAR(50),
    ThirdTrancheBankName VARCHAR(100),
    ThirdTranchePaymentDate DATE NULL,
    ThirdTranchePhone VARCHAR(20),
    ThirdTrancheGender ENUM('Male', 'Female', 'Other', 'Unknown'),
    ThirdTrancheAge INT CHECK (ThirdTrancheAge >= 0 AND ThirdTrancheAge <= 120),
    ThirdTrancheIDType VARCHAR(50),
    ThirdTrancheAmount DECIMAL(15,2) DEFAULT 0.00,
    
    -- Audit trail
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    updated_by INT,
    
    -- Foreign key constraints
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    
    -- Indexes for performance
    INDEX idx_state (State),
    INDEX idx_lga (LGA),
    INDEX idx_ward (Ward),
    INDEX idx_community (Community),
    INDEX idx_tranche_status (TrancheStatus),
    INDEX idx_created_at (created_at),
    INDEX idx_updated_at (updated_at),
    INDEX idx_first_payment_date (FirstTranchePaymentDate),
    INDEX idx_second_payment_date (SecondTranchePaymentDate),
    INDEX idx_third_payment_date (ThirdTranchePaymentDate),
    INDEX idx_location_composite (State, LGA, Ward, Community),
    INDEX idx_total_amount (TotalAmount)
);

-- =====================================================
-- AUDIT TRAIL TABLE
-- =====================================================

CREATE TABLE audit_log (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(50) NOT NULL,
    record_id VARCHAR(50) NOT NULL,
    action ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
    old_values JSON,
    new_values JSON,
    user_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_table_record (table_name, record_id),
    INDEX idx_action (action),
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
);

-- =====================================================
-- IMPORT/EXPORT TRACKING TABLES
-- =====================================================

CREATE TABLE import_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    file_size BIGINT NOT NULL,
    total_rows INT DEFAULT 0,
    processed_rows INT DEFAULT 0,
    successful_rows INT DEFAULT 0,
    failed_rows INT DEFAULT 0,
    status ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending',
    error_message TEXT,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_created_by (created_by),
    INDEX idx_created_at (created_at)
);

CREATE TABLE import_errors (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    import_job_id INT NOT NULL,
    row_number INT NOT NULL,
    field_name VARCHAR(100),
    error_message TEXT NOT NULL,
    row_data JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (import_job_id) REFERENCES import_jobs(id) ON DELETE CASCADE,
    INDEX idx_import_job (import_job_id),
    INDEX idx_row_number (row_number)
);

CREATE TABLE export_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    format ENUM('csv', 'excel') NOT NULL,
    filters JSON,
    total_records INT DEFAULT 0,
    status ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending',
    file_path VARCHAR(500),
    error_message TEXT,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_created_by (created_by),
    INDEX idx_created_at (created_at)
);

-- =====================================================
-- REFERENCE DATA TABLES
-- =====================================================

CREATE TABLE banks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bank_name VARCHAR(100) NOT NULL UNIQUE,
    bank_code VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_bank_name (bank_name),
    INDEX idx_active (is_active)
);

CREATE TABLE states (
    id INT AUTO_INCREMENT PRIMARY KEY,
    state_name VARCHAR(100) NOT NULL UNIQUE,
    state_code VARCHAR(10),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_state_name (state_name)
);

CREATE TABLE lgas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    state_id INT NOT NULL,
    lga_name VARCHAR(100) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE CASCADE,
    INDEX idx_state_id (state_id),
    INDEX idx_lga_name (lga_name),
    UNIQUE KEY unique_state_lga (state_id, lga_name)
);

-- =====================================================
-- SYSTEM CONFIGURATION TABLE
-- =====================================================

CREATE TABLE system_config (
    config_key VARCHAR(100) PRIMARY KEY,
    config_value TEXT,
    description TEXT,
    is_encrypted BOOLEAN DEFAULT FALSE,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- TRIGGERS FOR AUDIT TRAIL
-- =====================================================

DELIMITER $$

-- Trigger for beneficiaries INSERT
CREATE TRIGGER beneficiaries_audit_insert
AFTER INSERT ON beneficiaries
FOR EACH ROW
BEGIN
    INSERT INTO audit_log (table_name, record_id, action, new_values, user_id)
    VALUES ('beneficiaries', NEW.nidhh, 'INSERT', JSON_OBJECT(
        'nidhh', NEW.nidhh,
        'State', NEW.State,
        'LGA', NEW.LGA,
        'Ward', NEW.Ward,
        'Community', NEW.Community,
        'TrancheStatus', NEW.TrancheStatus,
        'TotalAmount', NEW.TotalAmount
    ), NEW.created_by);
END$$

-- Trigger for beneficiaries UPDATE
CREATE TRIGGER beneficiaries_audit_update
AFTER UPDATE ON beneficiaries
FOR EACH ROW
BEGIN
    INSERT INTO audit_log (table_name, record_id, action, old_values, new_values, user_id)
    VALUES ('beneficiaries', NEW.nidhh, 'UPDATE', 
        JSON_OBJECT(
            'TrancheStatus', OLD.TrancheStatus,
            'TotalAmount', OLD.TotalAmount,
            'FirstTrancheRecipient', OLD.FirstTrancheRecipient,
            'SecondTrancheRecipient', OLD.SecondTrancheRecipient,
            'ThirdTrancheRecipient', OLD.ThirdTrancheRecipient
        ),
        JSON_OBJECT(
            'TrancheStatus', NEW.TrancheStatus,
            'TotalAmount', NEW.TotalAmount,
            'FirstTrancheRecipient', NEW.FirstTrancheRecipient,
            'SecondTrancheRecipient', NEW.SecondTrancheRecipient,
            'ThirdTrancheRecipient', NEW.ThirdTrancheRecipient
        ), 
        NEW.updated_by);
END$$

-- Trigger for beneficiaries DELETE
CREATE TRIGGER beneficiaries_audit_delete
BEFORE DELETE ON beneficiaries
FOR EACH ROW
BEGIN
    INSERT INTO audit_log (table_name, record_id, action, old_values, user_id)
    VALUES ('beneficiaries', OLD.nidhh, 'DELETE', JSON_OBJECT(
        'nidhh', OLD.nidhh,
        'State', OLD.State,
        'LGA', OLD.LGA,
        'Ward', OLD.Ward,
        'Community', OLD.Community,
        'TrancheStatus', OLD.TrancheStatus,
        'TotalAmount', OLD.TotalAmount
    ), @current_user_id);
END$$

DELIMITER ;

-- =====================================================
-- STORED PROCEDURES
-- =====================================================

DELIMITER $$

-- Procedure to calculate and update tranche status
CREATE PROCEDURE UpdateTrancheStatus(IN p_nidhh VARCHAR(50))
BEGIN
    DECLARE v_completed_tranches INT DEFAULT 0;
    DECLARE v_total_amount DECIMAL(15,2) DEFAULT 0.00;
    DECLARE v_new_status ENUM('NotStarted', 'Partial', 'Completed');
    
    -- Count completed tranches and calculate total amount
    SELECT 
        (CASE WHEN FirstTranchePaymentDate IS NOT NULL THEN 1 ELSE 0 END) +
        (CASE WHEN SecondTranchePaymentDate IS NOT NULL THEN 1 ELSE 0 END) +
        (CASE WHEN ThirdTranchePaymentDate IS NOT NULL THEN 1 ELSE 0 END),
        COALESCE(FirstTrancheAmount, 0) + COALESCE(SecondTrancheAmount, 0) + COALESCE(ThirdTrancheAmount, 0)
    INTO v_completed_tranches, v_total_amount
    FROM beneficiaries 
    WHERE nidhh = p_nidhh;
    
    -- Determine new status
    IF v_completed_tranches = 0 THEN
        SET v_new_status = 'NotStarted';
    ELSEIF v_completed_tranches = 3 THEN
        SET v_new_status = 'Completed';
    ELSE
        SET v_new_status = 'Partial';
    END IF;
    
    -- Update the record
    UPDATE beneficiaries 
    SET TrancheStatus = v_new_status, 
        TotalAmount = v_total_amount,
        updated_at = CURRENT_TIMESTAMP
    WHERE nidhh = p_nidhh;
END$$

-- Procedure to get dashboard statistics
CREATE PROCEDURE GetDashboardStats()
BEGIN
    SELECT 
        COUNT(*) as total_beneficiaries,
        SUM(CASE WHEN TrancheStatus = 'NotStarted' THEN 1 ELSE 0 END) as not_started,
        SUM(CASE WHEN TrancheStatus = 'Partial' THEN 1 ELSE 0 END) as partial,
        SUM(CASE WHEN TrancheStatus = 'Completed' THEN 1 ELSE 0 END) as completed,
        SUM(TotalAmount) as total_amount_disbursed,
        AVG(TotalAmount) as average_amount_per_household,
        COUNT(CASE WHEN FirstTranchePaymentDate IS NOT NULL THEN 1 END) as first_tranche_completed,
        COUNT(CASE WHEN SecondTranchePaymentDate IS NOT NULL THEN 1 END) as second_tranche_completed,
        COUNT(CASE WHEN ThirdTranchePaymentDate IS NOT NULL THEN 1 END) as third_tranche_completed
    FROM beneficiaries;
END$$

-- Procedure to get demographic statistics
CREATE PROCEDURE GetDemographicStats()
BEGIN
    -- Gender distribution across all tranches
    SELECT 'Gender Distribution' as category,
        SUM(CASE WHEN FirstTrancheGender = 'Male' OR SecondTrancheGender = 'Male' OR ThirdTrancheGender = 'Male' THEN 1 ELSE 0 END) as male_count,
        SUM(CASE WHEN FirstTrancheGender = 'Female' OR SecondTrancheGender = 'Female' OR ThirdTrancheGender = 'Female' THEN 1 ELSE 0 END) as female_count,
        SUM(CASE WHEN FirstTrancheGender = 'Other' OR SecondTrancheGender = 'Other' OR ThirdTrancheGender = 'Other' THEN 1 ELSE 0 END) as other_count
    FROM beneficiaries
    
    UNION ALL
    
    -- Age distribution
    SELECT 'Age Distribution' as category,
        COUNT(CASE WHEN (FirstTrancheAge BETWEEN 0 AND 17) OR (SecondTrancheAge BETWEEN 0 AND 17) OR (ThirdTrancheAge BETWEEN 0 AND 17) THEN 1 END) as under_18,
        COUNT(CASE WHEN (FirstTrancheAge BETWEEN 18 AND 64) OR (SecondTrancheAge BETWEEN 18 AND 64) OR (ThirdTrancheAge BETWEEN 18 AND 64) THEN 1 END) as adult,
        COUNT(CASE WHEN (FirstTrancheAge >= 65) OR (SecondTrancheAge >= 65) OR (ThirdTrancheAge >= 65) THEN 1 END) as senior
    FROM beneficiaries;
END$$

DELIMITER ;

-- =====================================================
-- VIEWS FOR REPORTING
-- =====================================================

-- View for beneficiary summary with location hierarchy
CREATE VIEW beneficiary_summary AS
SELECT 
    nidhh,
    CONCAT(State, ' > ', LGA, ' > ', Ward, ' > ', Community) as full_location,
    State,
    LGA,
    Ward,
    Community,
    TrancheStatus,
    TotalAmount,
    (CASE WHEN FirstTranchePaymentDate IS NOT NULL THEN 1 ELSE 0 END) +
    (CASE WHEN SecondTranchePaymentDate IS NOT NULL THEN 1 ELSE 0 END) +
    (CASE WHEN ThirdTranchePaymentDate IS NOT NULL THEN 1 ELSE 0 END) as completed_tranches,
    created_at,
    updated_at
FROM beneficiaries;

-- View for payment timeline
CREATE VIEW payment_timeline AS
SELECT 
    nidhh,
    State,
    LGA,
    Ward,
    Community,
    1 as tranche_number,
    FirstTranchePaymentDate as payment_date,
    FirstTrancheAmount as amount,
    FirstTrancheRecipient as recipient,
    FirstTrancheBankName as bank_name
FROM beneficiaries 
WHERE FirstTranchePaymentDate IS NOT NULL

UNION ALL

SELECT 
    nidhh,
    State,
    LGA,
    Ward,
    Community,
    2 as tranche_number,
    SecondTranchePaymentDate as payment_date,
    SecondTrancheAmount as amount,
    SecondTrancheRecipient as recipient,
    SecondTrancheBankName as bank_name
FROM beneficiaries 
WHERE SecondTranchePaymentDate IS NOT NULL

UNION ALL

SELECT 
    nidhh,
    State,
    LGA,
    Ward,
    Community,
    3 as tranche_number,
    ThirdTranchePaymentDate as payment_date,
    ThirdTrancheAmount as amount,
    ThirdTrancheRecipient as recipient,
    ThirdTrancheBankName as bank_name
FROM beneficiaries 
WHERE ThirdTranchePaymentDate IS NOT NULL

ORDER BY payment_date DESC;

SET FOREIGN_KEY_CHECKS = 1;

