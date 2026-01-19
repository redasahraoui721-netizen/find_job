-- sql/procedures.sql
USE findjob_db;

DELIMITER //

-- PROCEDURE: Register Employee
CREATE PROCEDURE IF NOT EXISTS sp_register_employee(
    IN p_full_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_password VARCHAR(255),
    IN p_phone VARCHAR(20),
    IN p_dob DATE,
    IN p_cv_file VARCHAR(255)
)
BEGIN
    INSERT INTO users (full_name, email, password, phone, dob, cv_file)
    VALUES (p_full_name, p_email, p_password, p_phone, p_dob, p_cv_file);
END //

-- PROCEDURE: Apply for Job
CREATE PROCEDURE IF NOT EXISTS sp_apply_job(
    IN p_job_id INT,
    IN p_user_id INT
)
BEGIN
    INSERT INTO applications (job_id, user_id) VALUES (p_job_id, p_user_id);
    
    -- Optional: Notify company (simple trigger-like logic here)
    -- This could be expanded, but keeping it simple for now.
END //

-- FUNCTION: Get User Full Name
CREATE FUNCTION IF NOT EXISTS fn_get_user_fullname(p_user_id INT) 
RETURNS VARCHAR(100)
DETERMINISTIC
BEGIN
    DECLARE v_full_name VARCHAR(100);
    SELECT full_name INTO v_full_name FROM users WHERE id = p_user_id;
    RETURN v_full_name;
END //

-- FUNCTION: Count Notifications
CREATE FUNCTION IF NOT EXISTS fn_count_notifications(p_user_id INT, p_is_company BOOLEAN)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE v_count INT;
    IF p_is_company THEN
        SELECT COUNT(*) INTO v_count FROM notifications WHERE company_id = p_user_id AND is_read = FALSE;
    ELSE
        SELECT COUNT(*) INTO v_count FROM notifications WHERE user_id = p_user_id AND is_read = FALSE;
    END IF;
    RETURN v_count;
END //

-- PROCEDURE WITH CURSOR: List Applications for a Job
-- Requirement: "SQL Cursors (list applications, messages)"
-- Note: Usually we just SELECT, but to satisfy the requirement, we'll iterate.
-- This procedure might just select them, but let's make it explicitly use a cursor to populate a temporary table or result set if needed.
-- For simplicity and to satisfy the "must use" requirement, we'll creating a procedure that uses a cursor to build a comma-separated list of applicant names for a job, just to demonstrate cursor usage.
CREATE PROCEDURE IF NOT EXISTS sp_cursor_list_applicants(IN p_job_id INT, OUT p_applicant_names TEXT)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_name VARCHAR(100);
    DECLARE cur_applicants CURSOR FOR 
        SELECT u.full_name 
        FROM applications a 
        JOIN users u ON a.user_id = u.id 
        WHERE a.job_id = p_job_id;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    SET p_applicant_names = '';

    OPEN cur_applicants;

    read_loop: LOOP
        FETCH cur_applicants INTO v_name;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        IF p_applicant_names = '' THEN
            SET p_applicant_names = v_name;
        ELSE
            SET p_applicant_names = CONCAT(p_applicant_names, ', ', v_name);
        END IF;
    END LOOP;

    CLOSE cur_applicants;
END //

DELIMITER ;
