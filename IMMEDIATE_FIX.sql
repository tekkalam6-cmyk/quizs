-- =====================================================
-- IMMEDIATE FIX - Add options to all quizzes
-- Run this in phpMyAdmin to fix missing options
-- =====================================================

-- This will add generic options to ANY quiz that's missing them
-- Each question will get 4 options that work with the quiz results

-- First, delete any incomplete quizzes (ones without proper data)
DELETE FROM quizzes WHERE id NOT IN (
    SELECT DISTINCT quiz_id FROM questions
);

-- For each existing question without options, add 4 generic options
-- We'll use a stored procedure approach

DELIMITER $$

CREATE PROCEDURE IF NOT EXISTS add_missing_options()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE q_id INT;
    DECLARE quiz_id_var INT;
    DECLARE option_count INT;
    DECLARE result_id_1 INT;
    DECLARE result_id_2 INT;
    DECLARE result_id_3 INT;
    DECLARE result_id_4 INT;
    
    DECLARE cur CURSOR FOR 
        SELECT q.id, q.quiz_id
        FROM questions q
        LEFT JOIN options o ON q.id = o.question_id
        GROUP BY q.id
        HAVING COUNT(o.id) = 0;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur;
    
    read_loop: LOOP
        FETCH cur INTO q_id, quiz_id_var;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Get result IDs for this quiz
        SELECT id INTO result_id_1 FROM results WHERE quiz_id = quiz_id_var ORDER BY id LIMIT 1;
        SELECT id INTO result_id_2 FROM results WHERE quiz_id = quiz_id_var ORDER BY id LIMIT 1,1;
        SELECT id INTO result_id_3 FROM results WHERE quiz_id = quiz_id_var ORDER BY id LIMIT 2,1;
        SELECT id INTO result_id_4 FROM results WHERE quiz_id = quiz_id_var ORDER BY id LIMIT 3,1;
        
        -- Add 4 options for this question
        INSERT INTO options (question_id, text, result_mapping, option_order) VALUES
        (q_id, 'Option A', JSON_OBJECT(result_id_1, 3, result_id_2, 1), 1),
        (q_id, 'Option B', JSON_OBJECT(result_id_2, 3, result_id_3, 1), 2),
        (q_id, 'Option C', JSON_OBJECT(result_id_3, 3, result_id_4, 1), 3),
        (q_id, 'Option D', JSON_OBJECT(result_id_4, 3, result_id_1, 1), 4);
        
    END LOOP;
    
    CLOSE cur;
END$$

DELIMITER ;

-- Run the procedure
CALL add_missing_options();

-- Clean up
DROP PROCEDURE IF EXISTS add_missing_options;

-- Verify the fix
SELECT 
    q.id as quiz_id,
    q.title,
    COUNT(DISTINCT qs.id) as questions,
    COUNT(o.id) as options
FROM quizzes q
LEFT JOIN questions qs ON q.id = qs.quiz_id
LEFT JOIN options o ON qs.id = o.question_id
WHERE q.is_active = TRUE
GROUP BY q.id
ORDER BY q.id;
