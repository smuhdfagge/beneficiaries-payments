-- HoPE Beneficiaries System - Database Initialization
-- This script initializes the database with default data

USE hope_beneficiaries;

-- =====================================================
-- DEFAULT ADMIN USER
-- =====================================================
-- Password: admin123 (hashed with PHP password_hash)
INSERT INTO users (username, email, password_hash, role, first_name, last_name, is_active) VALUES
('admin', 'admin@hope.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'System', 'Administrator', TRUE),
('demo_user', 'user@hope.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'StandardUser', 'Demo', 'User', TRUE);

-- =====================================================
-- SAMPLE BANKS DATA
-- =====================================================
INSERT INTO banks (bank_name, bank_code, is_active) VALUES
('First Bank of Nigeria', '011', TRUE),
('United Bank for Africa', '033', TRUE),
('Zenith Bank', '057', TRUE),
('Access Bank', '044', TRUE),
('Guaranty Trust Bank', '058', TRUE),
('Fidelity Bank', '070', TRUE),
('Union Bank of Nigeria', '032', TRUE),
('Sterling Bank', '232', TRUE),
('Stanbic IBTC Bank', '221', TRUE),
('Ecobank Nigeria', '050', TRUE),
('First City Monument Bank', '214', TRUE),
('Wema Bank', '035', TRUE),
('Keystone Bank', '082', TRUE),
('Polaris Bank', '076', TRUE),
('Unity Bank', '215', TRUE);

-- =====================================================
-- SAMPLE STATES AND LGAs (Nigerian States)
-- =====================================================
INSERT INTO states (state_name, state_code, is_active) VALUES
('Abia', 'AB', TRUE),
('Adamawa', 'AD', TRUE),
('Akwa Ibom', 'AK', TRUE),
('Anambra', 'AN', TRUE),
('Bauchi', 'BA', TRUE),
('Bayelsa', 'BY', TRUE),
('Benue', 'BN', TRUE),
('Borno', 'BO', TRUE),
('Cross River', 'CR', TRUE),
('Delta', 'DE', TRUE),
('Ebonyi', 'EB', TRUE),
('Edo', 'ED', TRUE),
('Ekiti', 'EK', TRUE),
('Enugu', 'EN', TRUE),
('FCT', 'FC', TRUE),
('Gombe', 'GO', TRUE),
('Imo', 'IM', TRUE),
('Jigawa', 'JI', TRUE),
('Kaduna', 'KD', TRUE),
('Kano', 'KN', TRUE),
('Katsina', 'KT', TRUE),
('Kebbi', 'KE', TRUE),
('Kogi', 'KO', TRUE),
('Kwara', 'KW', TRUE),
('Lagos', 'LA', TRUE),
('Nasarawa', 'NA', TRUE),
('Niger', 'NI', TRUE),
('Ogun', 'OG', TRUE),
('Ondo', 'ON', TRUE),
('Osun', 'OS', TRUE),
('Oyo', 'OY', TRUE),
('Plateau', 'PL', TRUE),
('Rivers', 'RI', TRUE),
('Sokoto', 'SO', TRUE),
('Taraba', 'TA', TRUE),
('Yobe', 'YO', TRUE),
('Zamfara', 'ZA', TRUE);

-- Sample LGAs for a few states (you can expand this)
INSERT INTO lgas (state_id, lga_name, is_active) VALUES
-- Lagos State LGAs
(25, 'Agege', TRUE),
(25, 'Ajeromi-Ifelodun', TRUE),
(25, 'Alimosho', TRUE),
(25, 'Amuwo-Odofin', TRUE),
(25, 'Apapa', TRUE),
(25, 'Badagry', TRUE),
(25, 'Epe', TRUE),
(25, 'Eti Osa', TRUE),
(25, 'Ibeju-Lekki', TRUE),
(25, 'Ifako-Ijaiye', TRUE),
(25, 'Ikeja', TRUE),
(25, 'Ikorodu', TRUE),
(25, 'Kosofe', TRUE),
(25, 'Lagos Island', TRUE),
(25, 'Lagos Mainland', TRUE),
(25, 'Mushin', TRUE),
(25, 'Ojo', TRUE),
(25, 'Oshodi-Isolo', TRUE),
(25, 'Shomolu', TRUE),
(25, 'Surulere', TRUE),

-- Kano State LGAs
(20, 'Ajingi', TRUE),
(20, 'Albasu', TRUE),
(20, 'Bagwai', TRUE),
(20, 'Bebeji', TRUE),
(20, 'Bichi', TRUE),
(20, 'Bunkure', TRUE),
(20, 'Dala', TRUE),
(20, 'Dambatta', TRUE),
(20, 'Dawakin Kudu', TRUE),
(20, 'Dawakin Tofa', TRUE),
(20, 'Doguwa', TRUE),
(20, 'Fagge', TRUE),
(20, 'Gabasawa', TRUE),
(20, 'Garko', TRUE),
(20, 'Garun Mallam', TRUE),
(20, 'Gaya', TRUE),
(20, 'Gezawa', TRUE),
(20, 'Gwale', TRUE),
(20, 'Gwarzo', TRUE),
(20, 'Kabo', TRUE),
(20, 'Kano Municipal', TRUE),
(20, 'Karaye', TRUE),
(20, 'Kibiya', TRUE),
(20, 'Kiru', TRUE),
(20, 'Kumbotso', TRUE),
(20, 'Kunchi', TRUE),
(20, 'Kura', TRUE),
(20, 'Madobi', TRUE),
(20, 'Makoda', TRUE),
(20, 'Minjibir', TRUE),
(20, 'Nasarawa', TRUE),
(20, 'Rano', TRUE),
(20, 'Rimin Gado', TRUE),
(20, 'Rogo', TRUE),
(20, 'Shanono', TRUE),
(20, 'Sumaila', TRUE),
(20, 'Takai', TRUE),
(20, 'Tarauni', TRUE),
(20, 'Tofa', TRUE),
(20, 'Tsanyawa', TRUE),
(20, 'Tudun Wada', TRUE),
(20, 'Ungogo', TRUE),
(20, 'Warawa', TRUE),
(20, 'Wudil', TRUE);

-- =====================================================
-- SYSTEM CONFIGURATION
-- =====================================================
INSERT INTO system_config (config_key, config_value, description, is_encrypted) VALUES
('app_name', 'HoPE Beneficiaries Management System', 'Application name displayed in UI', FALSE),
('app_version', '1.0.0', 'Current application version', FALSE),
('max_upload_size', '50', 'Maximum file upload size in MB', FALSE),
('session_timeout', '3600', 'Session timeout in seconds (1 hour)', FALSE),
('pagination_limit', '25', 'Default number of records per page', FALSE),
('password_min_length', '8', 'Minimum password length', FALSE),
('enable_audit_log', '1', 'Enable audit logging (1=yes, 0=no)', FALSE),
('default_tranche_amount', '50000.00', 'Default amount per tranche in Naira', FALSE),
('csv_batch_size', '1000', 'Number of records to process per batch during CSV import', FALSE),
('export_batch_size', '5000', 'Number of records to process per batch during export', FALSE),
('backup_retention_days', '30', 'Number of days to retain database backups', FALSE),
('maintenance_mode', '0', 'Enable maintenance mode (1=yes, 0=no)', FALSE);

-- =====================================================
-- SAMPLE BENEFICIARIES DATA (for testing)
-- =====================================================
INSERT INTO beneficiaries (
    nidhh, State, LGA, Ward, Community, HouseHoldNo, HAddress, 
    TrancheStatus, TotalAmount,
    FirstTrancheRecipient, FirstTrancheAccountNumber, FirstTrancheBankName, 
    FirstTranchePaymentDate, FirstTranchePhone, FirstTrancheGender, 
    FirstTrancheAge, FirstTrancheIDType, FirstTrancheAmount,
    created_by, updated_by
) VALUES
('NIDHH001', 'Lagos', 'Ikeja', 'Ward 1', 'Ikeja GRA', 'HH001', '123 Allen Avenue, Ikeja', 
 'Completed', 150000.00,
 'Adebayo Johnson', '0123456789', 'First Bank of Nigeria', 
 '2024-01-15', '+2348012345678', 'Male', 
 45, 'National ID', 50000.00,
 1, 1),

('NIDHH002', 'Lagos', 'Surulere', 'Ward 3', 'Iponri', 'HH002', '45 Bode Thomas Street, Surulere', 
 'Partial', 100000.00,
 'Fatima Abdullahi', '0987654321', 'Zenith Bank', 
 '2024-01-20', '+2348087654321', 'Female', 
 38, 'Voters Card', 50000.00,
 1, 1),

('NIDHH003', 'Kano', 'Kano Municipal', 'Ward 5', 'Sabon Gari', 'HH003', '78 Ibrahim Taiwo Road, Kano', 
 'NotStarted', 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

('NIDHH004', 'Lagos', 'Alimosho', 'Ward 2', 'Egbeda', 'HH004', '12 Idimu Road, Egbeda', 
 'Partial', 50000.00,
 'Chioma Okafor', '1122334455', 'Access Bank', 
 '2024-02-01', '+2348011223344', 'Female', 
 29, 'National ID', 50000.00,
 1, 1),

('NIDHH005', 'Kano', 'Gwale', 'Ward 1', 'Gwale Central', 'HH005', '34 Murtala Mohammed Way, Kano', 
 'Completed', 150000.00,
 'Musa Ibrahim', '5566778899', 'UBA', 
 '2024-01-10', '+2348055667788', 'Male', 
 52, 'Drivers License', 50000.00,
 1, 1);

-- Update the sample data to include second and third tranches for completed records
UPDATE beneficiaries SET 
    SecondTrancheRecipient = 'Adebayo Johnson',
    SecondTrancheAccountNumber = '0123456789',
    SecondTrancheBankName = 'First Bank of Nigeria',
    SecondTranchePaymentDate = '2024-02-15',
    SecondTranchePhone = '+2348012345678',
    SecondTrancheGender = 'Male',
    SecondTrancheAge = 45,
    SecondTrancheIDType = 'National ID',
    SecondTrancheAmount = 50000.00,
    ThirdTrancheRecipient = 'Adebayo Johnson',
    ThirdTrancheAccountNumber = '0123456789',
    ThirdTrancheBankName = 'First Bank of Nigeria',
    ThirdTranchePaymentDate = '2024-03-15',
    ThirdTranchePhone = '+2348012345678',
    ThirdTrancheGender = 'Male',
    ThirdTrancheAge = 45,
    ThirdTrancheIDType = 'National ID',
    ThirdTrancheAmount = 50000.00
WHERE nidhh = 'NIDHH001';

UPDATE beneficiaries SET 
    SecondTrancheRecipient = 'Musa Ibrahim',
    SecondTrancheAccountNumber = '5566778899',
    SecondTrancheBankName = 'UBA',
    SecondTranchePaymentDate = '2024-02-10',
    SecondTranchePhone = '+2348055667788',
    SecondTrancheGender = 'Male',
    SecondTrancheAge = 52,
    SecondTrancheIDType = 'Drivers License',
    SecondTrancheAmount = 50000.00,
    ThirdTrancheRecipient = 'Musa Ibrahim',
    ThirdTrancheAccountNumber = '5566778899',
    ThirdTrancheBankName = 'UBA',
    ThirdTranchePaymentDate = '2024-03-10',
    ThirdTranchePhone = '+2348055667788',
    ThirdTrancheGender = 'Male',
    ThirdTrancheAge = 52,
    ThirdTrancheIDType = 'Drivers License',
    ThirdTrancheAmount = 50000.00
WHERE nidhh = 'NIDHH005';

-- =====================================================
-- CREATE INDEXES FOR BETTER PERFORMANCE
-- =====================================================

-- Additional composite indexes for common queries
CREATE INDEX idx_beneficiaries_location_status ON beneficiaries (State, LGA, TrancheStatus);
CREATE INDEX idx_beneficiaries_payment_dates ON beneficiaries (FirstTranchePaymentDate, SecondTranchePaymentDate, ThirdTranchePaymentDate);
CREATE INDEX idx_audit_log_date_user ON audit_log (created_at, user_id);
CREATE INDEX idx_import_jobs_status_date ON import_jobs (status, created_at);

-- =====================================================
-- VERIFY INSTALLATION
-- =====================================================

-- Display summary of installed data
SELECT 'Database Installation Summary' as info;
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as total_banks FROM banks;
SELECT COUNT(*) as total_states FROM states;
SELECT COUNT(*) as total_lgas FROM lgas;
SELECT COUNT(*) as total_beneficiaries FROM beneficiaries;
SELECT COUNT(*) as total_config_items FROM system_config;

-- Display sample beneficiary data
SELECT 
    nidhh,
    State,
    LGA,
    Community,
    TrancheStatus,
    TotalAmount,
    created_at
FROM beneficiaries
ORDER BY created_at DESC
LIMIT 5;

