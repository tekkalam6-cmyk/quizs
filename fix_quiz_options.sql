-- =====================================================
-- FIX: Add Missing Options to "What Type of Friend Are You?" Quiz
-- =====================================================

-- This adds the 4 answer options for each of the 10 questions
-- Import this file in phpMyAdmin to fix the missing options

-- Get the quiz and question IDs (adjust if your IDs are different)
-- Quiz ID should be 4 (or check your quizzes table)

-- Question 1: How do you greet your friends?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(4, 'Big hug and excitement!', '{"1": 3, "2": 0, "3": 1, "4": 0}', 1),
(4, 'Casual wave or nod', '{"1": 0, "2": 1, "3": 3, "4": 2}', 2),
(4, 'Warm smile and hello', '{"1": 2, "2": 0, "3": 0, "4": 3}', 3),
(4, 'Inside joke or meme reference', '{"1": 1, "2": 3, "3": 0, "4": 1}', 4);

-- Question 2: How do you react when someone vents to you?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(5, 'Listen carefully and offer advice', '{"1": 1, "2": 0, "3": 3, "4": 2}', 1),
(5, 'Give them a hug and support', '{"1": 3, "2": 0, "3": 1, "4": 3}', 2),
(5, 'Try to make them laugh', '{"1": 0, "2": 3, "3": 0, "4": 1}', 3),
(5, 'Ask questions to understand better', '{"1": 2, "2": 1, "3": 3, "4": 0}', 4);

-- Question 3: What's your biggest strength as a friend?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(6, 'Always being there', '{"1": 3, "2": 0, "3": 1, "4": 2}', 1),
(6, 'Making people laugh', '{"1": 0, "2": 3, "3": 0, "4": 1}', 2),
(6, 'Giving great advice', '{"1": 1, "2": 0, "3": 3, "4": 1}', 3),
(6, 'Being a good listener', '{"1": 2, "2": 0, "3": 2, "4": 3}', 4);

-- Question 4: How often do you check on people?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(7, 'Daily! I always reach out', '{"1": 3, "2": 0, "3": 1, "4": 3}', 1),
(7, 'Few times a week', '{"1": 2, "2": 1, "3": 2, "4": 2}', 2),
(7, 'When I remember', '{"1": 0, "2": 2, "3": 1, "4": 0}', 3),
(7, 'When they reach out first', '{"1": 1, "2": 3, "3": 3, "4": 1}', 4);

-- Question 5: What do you value most in friendships?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(8, 'Loyalty and trust', '{"1": 3, "2": 0, "3": 2, "4": 1}', 1),
(8, 'Fun and laughter', '{"1": 0, "2": 3, "3": 0, "4": 1}', 2),
(8, 'Deep conversations', '{"1": 1, "2": 0, "3": 3, "4": 2}', 3),
(8, 'Understanding and empathy', '{"1": 2, "2": 0, "3": 1, "4": 3}', 4);

-- Question 6: How do you handle misunderstandings?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(9, 'Talk it out immediately', '{"1": 3, "2": 0, "3": 2, "4": 1}', 1),
(9, 'Make a joke to lighten mood', '{"1": 0, "2": 3, "3": 0, "4": 1}', 2),
(9, 'Think it through first', '{"1": 1, "2": 1, "3": 3, "4": 2}', 3),
(9, 'Listen to their side', '{"1": 2, "2": 0, "3": 1, "4": 3}', 4);

-- Question 7: What kind of hangouts do you prefer?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(10, 'Cozy movie nights', '{"1": 2, "2": 0, "3": 1, "4": 3}', 1),
(10, 'Adventure and activities', '{"1": 1, "2": 3, "3": 0, "4": 0}', 2),
(10, 'Deep talks over coffee', '{"1": 1, "2": 0, "3": 3, "4": 2}', 3),
(10, 'Whatever everyone wants', '{"1": 3, "2": 1, "3": 1, "4": 2}', 4);

-- Question 8: How do you show support?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(11, 'Always showing up', '{"1": 3, "2": 0, "3": 1, "4": 2}', 1),
(11, 'Cheering them on loudly', '{"1": 1, "2": 3, "3": 0, "4": 1}', 2),
(11, 'Offering helpful advice', '{"1": 1, "2": 0, "3": 3, "4": 1}', 3),
(11, 'Listening without judgment', '{"1": 2, "2": 0, "3": 2, "4": 3}', 4);

-- Question 9: What do you bring to group chats?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(12, 'Consistent replies and support', '{"1": 3, "2": 0, "3": 1, "4": 2}', 1),
(12, 'Memes and jokes', '{"1": 0, "2": 3, "3": 0, "4": 1}', 2),
(12, 'Thoughtful responses', '{"1": 1, "2": 0, "3": 3, "4": 2}', 3),
(12, 'Positive energy', '{"1": 2, "2": 1, "3": 1, "4": 3}', 4);

-- Question 10: How would friends describe your vibe?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(13, 'Reliable and steady', '{"1": 3, "2": 0, "3": 2, "4": 1}', 1),
(13, 'Fun and spontaneous', '{"1": 0, "2": 3, "3": 0, "4": 1}', 2),
(13, 'Wise and thoughtful', '{"1": 1, "2": 0, "3": 3, "4": 1}', 3),
(13, 'Caring and warm', '{"1": 2, "2": 1, "3": 1, "4": 3}', 4);

-- =====================================================
-- IMPORTANT: Check your question IDs!
-- =====================================================
-- The question_id values (4-13) assume your questions start at ID 4
-- If your IDs are different, you need to adjust them
-- 
-- To find your question IDs, run this query:
-- SELECT id, text FROM questions WHERE quiz_id = 4;
-- 
-- Then update the question_id values above to match
-- =====================================================
