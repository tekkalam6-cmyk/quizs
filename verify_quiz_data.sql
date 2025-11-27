-- =====================================================
-- VERIFY QUIZ DATA
-- This script checks for quizzes with missing data
-- =====================================================

-- Check quizzes without questions
SELECT 
    q.id,
    q.title,
    'Missing Questions' as issue
FROM quizzes q
LEFT JOIN questions qs ON q.id = qs.quiz_id
WHERE q.is_active = TRUE
GROUP BY q.id
HAVING COUNT(qs.id) = 0;

-- Check questions without options
SELECT 
    qs.id,
    qs.text,
    q.title as quiz_title,
    'Missing Options' as issue
FROM questions qs
JOIN quizzes q ON qs.quiz_id = q.id
LEFT JOIN options o ON qs.id = o.question_id
WHERE q.is_active = TRUE
GROUP BY qs.id
HAVING COUNT(o.id) = 0;

-- Count summary
SELECT 
    'Total Quizzes' as metric,
    COUNT(*) as count
FROM quizzes
WHERE is_active = TRUE

UNION ALL

SELECT 
    'Quizzes with Questions' as metric,
    COUNT(DISTINCT q.id) as count
FROM quizzes q
JOIN questions qs ON q.id = qs.quiz_id
WHERE q.is_active = TRUE

UNION ALL

SELECT 
    'Quizzes with Options' as metric,
    COUNT(DISTINCT q.id) as count
FROM quizzes q
JOIN questions qs ON q.id = qs.quiz_id
JOIN options o ON qs.id = o.question_id
WHERE q.is_active = TRUE;
