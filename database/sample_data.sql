-- HoPE Beneficiaries System - Additional Sample Data
-- This script adds more comprehensive sample data for testing and demonstration

USE hope_beneficiaries;

-- =====================================================
-- ADDITIONAL SAMPLE BENEFICIARIES DATA
-- =====================================================

INSERT INTO beneficiaries (
    nidhh, State, LGA, Ward, Community, HouseHoldNo, HAddress, 
    TrancheStatus, TotalAmount,
    FirstTrancheRecipient, FirstTrancheAccountNumber, FirstTrancheBankName, 
    FirstTranchePaymentDate, FirstTranchePhone, FirstTrancheGender, 
    FirstTrancheAge, FirstTrancheIDType, FirstTrancheAmount,
    SecondTrancheRecipient, SecondTrancheAccountNumber, SecondTrancheBankName, 
    SecondTranchePaymentDate, SecondTranchePhone, SecondTrancheGender, 
    SecondTrancheAge, SecondTrancheIDType, SecondTrancheAmount,
    created_by, updated_by
) VALUES

-- Lagos State Beneficiaries
('NIDHH006', 'Lagos', 'Ikorodu', 'Ward 4', 'Ikorodu Town', 'HH006', '89 Lagos Road, Ikorodu', 
 'Partial', 100000.00,
 'Blessing Okoro', '2233445566', 'GTBank', 
 '2024-01-25', '+2348022334455', 'Female', 
 33, 'National ID', 50000.00,
 'Blessing Okoro', '2233445566', 'GTBank', 
 '2024-02-25', '+2348022334455', 'Female', 
 33, 'National ID', 50000.00,
 1, 1),

('NIDHH007', 'Lagos', 'Ojo', 'Ward 6', 'Alaba Market', 'HH007', '156 Alaba International Market Road', 
 'NotStarted', 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

('NIDHH008', 'Lagos', 'Badagry', 'Ward 2', 'Badagry Central', 'HH008', '67 Badagry Expressway', 
 'Completed', 150000.00,
 'Emmanuel Adeyemi', '3344556677', 'Fidelity Bank', 
 '2024-01-12', '+2348033445566', 'Male', 
 41, 'Voters Card', 50000.00,
 'Emmanuel Adeyemi', '3344556677', 'Fidelity Bank', 
 '2024-02-12', '+2348033445566', 'Male', 
 41, 'Voters Card', 50000.00,
 1, 1),

-- Kano State Beneficiaries
('NIDHH009', 'Kano', 'Fagge', 'Ward 3', 'Fagge Central', 'HH009', '23 Fagge Road, Kano', 
 'Partial', 50000.00,
 'Aisha Mohammed', '4455667788', 'Sterling Bank', 
 '2024-02-05', '+2348044556677', 'Female', 
 27, 'National ID', 50000.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

('NIDHH010', 'Kano', 'Tarauni', 'Ward 1', 'Tarauni Market', 'HH010', '45 Tarauni Market Square', 
 'NotStarted', 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

('NIDHH011', 'Kano', 'Dala', 'Ward 5', 'Dala Community', 'HH011', '78 Dala Local Government Road', 
 'Completed', 150000.00,
 'Yusuf Garba', '5566778800', 'Union Bank', 
 '2024-01-08', '+2348055667788', 'Male', 
 48, 'Drivers License', 50000.00,
 'Yusuf Garba', '5566778800', 'Union Bank', 
 '2024-02-08', '+2348055667788', 'Male', 
 48, 'Drivers License', 50000.00,
 1, 1),

-- Rivers State Beneficiaries
('NIDHH012', 'Rivers', 'Port Harcourt', 'Ward 1', 'Mile 1 Diobu', 'HH012', '12 Azikiwe Road, Port Harcourt', 
 'Partial', 100000.00,
 'Grace Nwosu', '6677889900', 'Ecobank', 
 '2024-01-30', '+2348066778899', 'Female', 
 35, 'National ID', 50000.00,
 'Grace Nwosu', '6677889900', 'Ecobank', 
 '2024-02-28', '+2348066778899', 'Female', 
 35, 'National ID', 50000.00,
 1, 1),

('NIDHH013', 'Rivers', 'Obio-Akpor', 'Ward 3', 'Rumuokwuta', 'HH013', '34 East-West Road, Rumuokwuta', 
 'NotStarted', 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

-- Kaduna State Beneficiaries
('NIDHH014', 'Kaduna', 'Kaduna North', 'Ward 2', 'Tudun Wada', 'HH014', '56 Ahmadu Bello Way, Kaduna', 
 'Completed', 150000.00,
 'Ibrahim Suleiman', '7788990011', 'FCMB', 
 '2024-01-18', '+2348077889900', 'Male', 
 39, 'National ID', 50000.00,
 'Ibrahim Suleiman', '7788990011', 'FCMB', 
 '2024-02-18', '+2348077889900', 'Male', 
 39, 'National ID', 50000.00,
 1, 1),

('NIDHH015', 'Kaduna', 'Kaduna South', 'Ward 4', 'Television', 'HH015', '89 Television Road, Kaduna', 
 'Partial', 50000.00,
 'Hauwa Aliyu', '8899001122', 'Wema Bank', 
 '2024-02-10', '+2348088990011', 'Female', 
 31, 'Voters Card', 50000.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

-- Ogun State Beneficiaries
('NIDHH016', 'Ogun', 'Abeokuta North', 'Ward 1', 'Ake', 'HH016', '23 Ake Palace Road, Abeokuta', 
 'NotStarted', 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

('NIDHH017', 'Ogun', 'Sagamu', 'Ward 3', 'Sagamu Central', 'HH017', '45 Sagamu-Ikorodu Road', 
 'Partial', 100000.00,
 'Folake Adebayo', '9900112233', 'Keystone Bank', 
 '2024-01-22', '+2348099001122', 'Female', 
 42, 'National ID', 50000.00,
 'Folake Adebayo', '9900112233', 'Keystone Bank', 
 '2024-02-22', '+2348099001122', 'Female', 
 42, 'National ID', 50000.00,
 1, 1),

-- Enugu State Beneficiaries
('NIDHH018', 'Enugu', 'Enugu North', 'Ward 2', 'Independence Layout', 'HH018', '67 Independence Layout, Enugu', 
 'Completed', 150000.00,
 'Chukwuma Okonkwo', '0011223344', 'Polaris Bank', 
 '2024-01-14', '+2348000112233', 'Male', 
 44, 'Drivers License', 50000.00,
 'Chukwuma Okonkwo', '0011223344', 'Polaris Bank', 
 '2024-02-14', '+2348000112233', 'Male', 
 44, 'Drivers License', 50000.00,
 1, 1),

('NIDHH019', 'Enugu', 'Enugu South', 'Ward 5', 'New Haven', 'HH019', '12 New Haven Road, Enugu', 
 'NotStarted', 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1),

('NIDHH020', 'Enugu', 'Nsukka', 'Ward 1', 'University Town', 'HH020', '89 University Road, Nsukka', 
 'Partial', 50000.00,
 'Ngozi Eze', '1122334455', 'Unity Bank', 
 '2024-02-15', '+2348011223344', 'Female', 
 28, 'National ID', 50000.00,
 NULL, NULL, NULL, 
 NULL, NULL, NULL, 
 NULL, NULL, 0.00,
 1, 1);

-- Complete the third tranche for completed beneficiaries
UPDATE beneficiaries SET 
    ThirdTrancheRecipient = FirstTrancheRecipient,
    ThirdTrancheAccountNumber = FirstTrancheAccountNumber,
    ThirdTrancheBankName = FirstTrancheBankName,
    ThirdTranchePaymentDate = DATE_ADD(SecondTranchePaymentDate, INTERVAL 30 DAY),
    ThirdTranchePhone = FirstTranchePhone,
    ThirdTrancheGender = FirstTrancheGender,
    ThirdTrancheAge = FirstTrancheAge,
    ThirdTrancheIDType = FirstTrancheIDType,
    ThirdTrancheAmount = 50000.00
WHERE nidhh IN ('NIDHH008', 'NIDHH011', 'NIDHH014', 'NIDHH018');

-- =====================================================
-- SAMPLE IMPORT JOB DATA
-- =====================================================

INSERT INTO import_jobs (
    filename, original_filename, file_size, total_rows, processed_rows, 
    successful_rows, failed_rows, status, started_at, completed_at, created_by
) VALUES
('import_20240101_001.csv', 'beneficiaries_january_2024.csv', 2048576, 1000, 1000, 995, 5, 'completed', 
 '2024-01-01 10:00:00', '2024-01-01 10:15:00', 1),
('import_20240115_002.csv', 'beneficiaries_update_january.csv', 1024000, 500, 500, 500, 0, 'completed', 
 '2024-01-15 14:30:00', '2024-01-15 14:40:00', 1),
('import_20240201_003.csv', 'february_beneficiaries.csv', 3072000, 1500, 750, 720, 30, 'failed', 
 '2024-02-01 09:00:00', '2024-02-01 09:45:00', 2);

-- Sample import errors
INSERT INTO import_errors (import_job_id, row_number, field_name, error_message, row_data) VALUES
(1, 45, 'FirstTrancheAccountNumber', 'Invalid account number format', '{"nidhh":"NIDHH045","FirstTrancheAccountNumber":"INVALID123"}'),
(1, 67, 'FirstTranchePhone', 'Phone number must be in E.164 format', '{"nidhh":"NIDHH067","FirstTranchePhone":"08012345"}'),
(1, 89, 'FirstTrancheAge', 'Age must be between 0 and 120', '{"nidhh":"NIDHH089","FirstTrancheAge":"150"}'),
(3, 123, 'nidhh', 'Duplicate NIDHH found', '{"nidhh":"NIDHH001","State":"Lagos"}'),
(3, 234, 'State', 'Invalid state name', '{"nidhh":"NIDHH234","State":"InvalidState"}');

-- =====================================================
-- SAMPLE EXPORT JOB DATA
-- =====================================================

INSERT INTO export_jobs (
    filename, format, filters, total_records, status, file_path, 
    started_at, completed_at, created_by
) VALUES
('export_20240201_beneficiaries.csv', 'csv', 
 '{"state":"Lagos","tranche_status":"Completed","date_from":"2024-01-01","date_to":"2024-01-31"}', 
 150, 'completed', '/exports/export_20240201_beneficiaries.csv', 
 '2024-02-01 16:00:00', '2024-02-01 16:05:00', 1),
('export_20240215_all_data.xlsx', 'excel', 
 '{"include_all":true}', 
 500, 'completed', '/exports/export_20240215_all_data.xlsx', 
 '2024-02-15 11:00:00', '2024-02-15 11:12:00', 1);

-- =====================================================
-- ADDITIONAL SYSTEM USERS
-- =====================================================

INSERT INTO users (username, email, password_hash, role, first_name, last_name, is_active) VALUES
('data_entry_1', 'dataentry1@hope.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'StandardUser', 'John', 'Doe', TRUE),
('data_entry_2', 'dataentry2@hope.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'StandardUser', 'Jane', 'Smith', TRUE),
('supervisor_1', 'supervisor1@hope.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Michael', 'Johnson', TRUE),
('analyst_1', 'analyst1@hope.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'StandardUser', 'Sarah', 'Williams', TRUE);

-- =====================================================
-- SAMPLE AUDIT LOG ENTRIES
-- =====================================================

INSERT INTO audit_log (table_name, record_id, action, old_values, new_values, user_id, ip_address, created_at) VALUES
('beneficiaries', 'NIDHH001', 'UPDATE', 
 '{"TrancheStatus":"Partial","TotalAmount":"100000.00"}',
 '{"TrancheStatus":"Completed","TotalAmount":"150000.00"}',
 1, '192.168.1.100', '2024-03-15 10:30:00'),
('beneficiaries', 'NIDHH002', 'UPDATE', 
 '{"FirstTranchePaymentDate":null}',
 '{"FirstTranchePaymentDate":"2024-01-20"}',
 2, '192.168.1.101', '2024-01-20 14:15:00'),
('beneficiaries', 'NIDHH021', 'INSERT', 
 NULL,
 '{"nidhh":"NIDHH021","State":"Abuja","LGA":"AMAC","TrancheStatus":"NotStarted"}',
 1, '192.168.1.100', '2024-02-01 09:00:00');

-- =====================================================
-- PERFORMANCE TEST DATA GENERATION
-- =====================================================

-- Generate additional beneficiaries for performance testing
-- This creates 100 additional records with varied data

DELIMITER $$

CREATE PROCEDURE GenerateTestData()
BEGIN
    DECLARE i INT DEFAULT 1;
    DECLARE v_states JSON DEFAULT JSON_ARRAY('Lagos', 'Kano', 'Rivers', 'Kaduna', 'Ogun', 'Enugu', 'Abuja', 'Delta', 'Oyo', 'Anambra');
    DECLARE v_lgas JSON DEFAULT JSON_ARRAY('Municipal', 'Central', 'North', 'South', 'East', 'West');
    DECLARE v_wards JSON DEFAULT JSON_ARRAY('Ward 1', 'Ward 2', 'Ward 3', 'Ward 4', 'Ward 5');
    DECLARE v_genders JSON DEFAULT JSON_ARRAY('Male', 'Female');
    DECLARE v_banks JSON DEFAULT JSON_ARRAY('First Bank', 'UBA', 'GTBank', 'Access Bank', 'Zenith Bank');
    DECLARE v_statuses JSON DEFAULT JSON_ARRAY('NotStarted', 'Partial', 'Completed');
    
    WHILE i <= 100 DO
        SET @nidhh = CONCAT('TEST', LPAD(i, 4, '0'));
        SET @state = JSON_UNQUOTE(JSON_EXTRACT(v_states, CONCAT('$[', FLOOR(RAND() * 10), ']')));
        SET @lga = CONCAT(@state, ' ', JSON_UNQUOTE(JSON_EXTRACT(v_lgas, CONCAT('$[', FLOOR(RAND() * 6), ']'))));
        SET @ward = JSON_UNQUOTE(JSON_EXTRACT(v_wards, CONCAT('$[', FLOOR(RAND() * 5), ']')));
        SET @community = CONCAT('Community ', i);
        SET @status = JSON_UNQUOTE(JSON_EXTRACT(v_statuses, CONCAT('$[', FLOOR(RAND() * 3), ']')));
        SET @gender = JSON_UNQUOTE(JSON_EXTRACT(v_genders, CONCAT('$[', FLOOR(RAND() * 2), ']')));
        SET @bank = JSON_UNQUOTE(JSON_EXTRACT(v_banks, CONCAT('$[', FLOOR(RAND() * 5), ']')));
        SET @age = FLOOR(18 + RAND() * 62); -- Age between 18 and 80
        SET @amount = CASE @status 
            WHEN 'NotStarted' THEN 0
            WHEN 'Partial' THEN 50000
            WHEN 'Completed' THEN 150000
        END;
        
        INSERT INTO beneficiaries (
            nidhh, State, LGA, Ward, Community, HouseHoldNo, HAddress,
            TrancheStatus, TotalAmount,
            FirstTrancheRecipient, FirstTrancheAccountNumber, FirstTrancheBankName,
            FirstTranchePaymentDate, FirstTranchePhone, FirstTrancheGender,
            FirstTrancheAge, FirstTrancheIDType, FirstTrancheAmount,
            created_by, updated_by
        ) VALUES (
            @nidhh, @state, @lga, @ward, @community, CONCAT('HH', LPAD(i, 4, '0')), 
            CONCAT(i, ' Test Street, ', @community),
            @status, @amount,
            CASE WHEN @status != 'NotStarted' THEN CONCAT('Test Recipient ', i) ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN LPAD(i, 10, '0') ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN @bank ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN DATE_ADD('2024-01-01', INTERVAL FLOOR(RAND() * 60) DAY) ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN CONCAT('+23480', LPAD(i, 8, '0')) ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN @gender ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN @age ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN 'National ID' ELSE NULL END,
            CASE WHEN @status != 'NotStarted' THEN 50000 ELSE 0 END,
            1, 1
        );
        
        SET i = i + 1;
    END WHILE;
END$$

DELIMITER ;

-- Execute the procedure to generate test data
CALL GenerateTestData();

-- Clean up the procedure
DROP PROCEDURE GenerateTestData;

-- =====================================================
-- DATA SUMMARY
-- =====================================================

SELECT 'Sample Data Installation Complete' as status;

SELECT 
    'Beneficiaries by State' as report_type,
    State,
    COUNT(*) as total_beneficiaries,
    SUM(CASE WHEN TrancheStatus = 'Completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN TrancheStatus = 'Partial' THEN 1 ELSE 0 END) as partial,
    SUM(CASE WHEN TrancheStatus = 'NotStarted' THEN 1 ELSE 0 END) as not_started,
    SUM(TotalAmount) as total_amount_disbursed
FROM beneficiaries 
GROUP BY State
ORDER BY total_beneficiaries DESC;

SELECT 
    'Overall Statistics' as report_type,
    COUNT(*) as total_beneficiaries,
    SUM(TotalAmount) as total_amount_disbursed,
    AVG(TotalAmount) as average_amount_per_household,
    COUNT(CASE WHEN FirstTranchePaymentDate IS NOT NULL THEN 1 END) as first_tranche_payments,
    COUNT(CASE WHEN SecondTranchePaymentDate IS NOT NULL THEN 1 END) as second_tranche_payments,
    COUNT(CASE WHEN ThirdTranchePaymentDate IS NOT NULL THEN 1 END) as third_tranche_payments
FROM beneficiaries;

