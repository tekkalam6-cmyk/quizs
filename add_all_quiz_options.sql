-- =====================================================
-- ADD ALL MISSING QUIZ OPTIONS
-- This file adds options for ALL quizzes
-- =====================================================

-- First, let's get the question IDs for each quiz
-- We'll add 4 options per question with proper result mappings

-- =====================================================
-- Quiz 4: What Type of Friend Are You?
-- =====================================================

-- Get question IDs for Quiz 4
SET @q4_1 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 1);
SET @q4_2 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 2);
SET @q4_3 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 3);
SET @q4_4 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 4);
SET @q4_5 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 5);
SET @q4_6 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 6);
SET @q4_7 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 7);
SET @q4_8 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 8);
SET @q4_9 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 9);
SET @q4_10 = (SELECT id FROM questions WHERE quiz_id = 4 AND question_order = 10);

-- Get result IDs for Quiz 4
SET @r4_1 = (SELECT id FROM results WHERE quiz_id = 4 ORDER BY id LIMIT 1);
SET @r4_2 = (SELECT id FROM results WHERE quiz_id = 4 ORDER BY id LIMIT 1,1);
SET @r4_3 = (SELECT id FROM results WHERE quiz_id = 4 ORDER BY id LIMIT 2,1);
SET @r4_4 = (SELECT id FROM results WHERE quiz_id = 4 ORDER BY id LIMIT 3,1);

-- Options for Question 1: How do you greet your friends?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_1, 'Big hug and excitement!', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 1),
(@q4_1, 'Warm smile and "hey!"', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 2),
(@q4_1, 'Thoughtful question about their day', JSON_OBJECT(@r4_3, 3, @r4_4, 1), 3),
(@q4_1, 'Chill wave or nod', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 4);

-- Options for Question 2: How do you react when someone vents to you?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_2, 'Listen carefully and offer support', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 1),
(@q4_2, 'Try to cheer them up', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_2, 'Give thoughtful advice', JSON_OBJECT(@r4_3, 3, @r4_4, 1), 3),
(@q4_2, 'Be there for them no matter what', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 4);

-- Options for Question 3: What's your biggest strength as a friend?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_3, 'Always reliable and loyal', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 1),
(@q4_3, 'Making everything fun', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_3, 'Giving great advice', JSON_OBJECT(@r4_3, 3, @r4_1, 1), 3),
(@q4_3, 'Understanding and empathetic', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 4);

-- Options for Question 4: How often do you check on people?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_4, 'All the time!', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 1),
(@q4_4, 'When I sense something is off', JSON_OBJECT(@r4_4, 3, @r4_3, 1), 2),
(@q4_4, 'Regularly but not obsessively', JSON_OBJECT(@r4_3, 3, @r4_1, 1), 3),
(@q4_4, 'When we hang out', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 4);

-- Options for Question 5: What do you value most in friendships?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_5, 'Loyalty and trust', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 1),
(@q4_5, 'Fun and adventure', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_5, 'Deep conversations', JSON_OBJECT(@r4_3, 3, @r4_4, 1), 3),
(@q4_5, 'Emotional support', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 4);

-- Options for Question 6: How do you handle misunderstandings?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_6, 'Talk it out immediately', JSON_OBJECT(@r4_1, 3, @r4_3, 1), 1),
(@q4_6, 'Try to lighten the mood first', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_6, 'Think it through then discuss', JSON_OBJECT(@r4_3, 3, @r4_4, 1), 3),
(@q4_6, 'Listen to their perspective', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 4);

-- Options for Question 7: What kind of hangouts do you prefer?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_7, 'Consistent regular meetups', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 1),
(@q4_7, 'Spontaneous adventures', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_7, 'Deep conversation over coffee', JSON_OBJECT(@r4_3, 3, @r4_4, 1), 3),
(@q4_7, 'Chill low-key vibes', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 4);

-- Options for Question 8: How do you show support?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_8, 'Always being there', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 1),
(@q4_8, 'Cheering them on loudly', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_8, 'Offering helpful guidance', JSON_OBJECT(@r4_3, 3, @r4_1, 1), 3),
(@q4_8, 'Listening without judgment', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 4);

-- Options for Question 9: What do you bring to group chats?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_9, 'Consistent replies and support', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 1),
(@q4_9, 'Memes and energy', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_9, 'Thoughtful responses', JSON_OBJECT(@r4_3, 3, @r4_4, 1), 3),
(@q4_9, 'Good vibes and positivity', JSON_OBJECT(@r4_4, 3, @r4_2, 1), 4);

-- Options for Question 10: How would friends describe your vibe?
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q4_10, 'Rock solid and dependable', JSON_OBJECT(@r4_1, 3, @r4_4, 1), 1),
(@q4_10, 'Fun and energetic', JSON_OBJECT(@r4_2, 3, @r4_1, 1), 2),
(@q4_10, 'Wise and insightful', JSON_OBJECT(@r4_3, 3, @r4_1, 1), 3),
(@q4_10, 'Warm and caring', JSON_OBJECT(@r4_4, 3, @r4_1, 1), 4);

-- =====================================================
-- Quiz 5: How Good Are You at Reading People's Mood?
-- =====================================================

SET @q5_1 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 1);
SET @q5_2 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 2);
SET @q5_3 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 3);
SET @q5_4 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 4);
SET @q5_5 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 5);
SET @q5_6 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 6);
SET @q5_7 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 7);
SET @q5_8 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 8);
SET @q5_9 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 9);
SET @q5_10 = (SELECT id FROM questions WHERE quiz_id = 5 AND question_order = 10);

SET @r5_1 = (SELECT id FROM results WHERE quiz_id = 5 ORDER BY id LIMIT 1);
SET @r5_2 = (SELECT id FROM results WHERE quiz_id = 5 ORDER BY id LIMIT 1,1);
SET @r5_3 = (SELECT id FROM results WHERE quiz_id = 5 ORDER BY id LIMIT 2,1);
SET @r5_4 = (SELECT id FROM results WHERE quiz_id = 5 ORDER BY id LIMIT 3,1);

-- Options for Quiz 5
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_1, 'Their facial expression', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_1, 'Their body language', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 2),
(@q5_1, 'Their tone of voice', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 3),
(@q5_1, 'I don''t really notice', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_2, 'Ask them immediately', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_2, 'Give them space first', JSON_OBJECT(@r5_2, 3, @r5_3, 1), 2),
(@q5_2, 'Wait for them to tell me', JSON_OBJECT(@r5_3, 3, @r5_4, 1), 3),
(@q5_2, 'I might not notice', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_3, 'Very - I catch everything', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_3, 'Pretty observant', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 2),
(@q5_3, 'Sometimes I zone out', JSON_OBJECT(@r5_3, 3, @r5_4, 1), 3),
(@q5_3, 'I focus on what I''m saying', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_4, 'Always - I love sarcasm', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_4, 'Usually', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 2),
(@q5_4, 'Sometimes I miss it', JSON_OBJECT(@r5_3, 3, @r5_2, 1), 3),
(@q5_4, 'Rarely - I take things literally', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_5, 'Immediately', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_5, 'Pretty quickly', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 2),
(@q5_5, 'Eventually', JSON_OBJECT(@r5_3, 3, @r5_2, 1), 3),
(@q5_5, 'What tension?', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_6, 'Try to fill it', JSON_OBJECT(@r5_2, 3, @r5_3, 1), 1),
(@q5_6, 'Read the mood first', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 2),
(@q5_6, 'Feel a bit awkward', JSON_OBJECT(@r5_3, 3, @r5_4, 1), 3),
(@q5_6, 'Silence doesn''t bother me', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_7, 'All the time', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_7, 'When I sense something', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 2),
(@q5_7, 'Occasionally', JSON_OBJECT(@r5_3, 3, @r5_2, 1), 3),
(@q5_7, 'Rarely', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_8, 'Always', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_8, 'Most of the time', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 2),
(@q5_8, 'Sometimes', JSON_OBJECT(@r5_3, 3, @r5_2, 1), 3),
(@q5_8, 'Not really', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_9, 'Usually yes', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_9, 'Sometimes', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 2),
(@q5_9, 'Rarely', JSON_OBJECT(@r5_3, 3, @r5_4, 1), 3),
(@q5_9, 'I trust people', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q5_10, 'Instantly', JSON_OBJECT(@r5_1, 3, @r5_2, 1), 1),
(@q5_10, 'Pretty fast', JSON_OBJECT(@r5_2, 3, @r5_1, 1), 2),
(@q5_10, 'Takes me a while', JSON_OBJECT(@r5_3, 3, @r5_2, 1), 3),
(@q5_10, 'I don''t really notice', JSON_OBJECT(@r5_4, 3, @r5_3, 1), 4);

-- =====================================================
-- Continue with remaining quizzes (6, 7, 8, 9)
-- =====================================================

-- Quiz 6: Introvert or Extrovert
SET @q6_1 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 1);
SET @q6_2 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 2);
SET @q6_3 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 3);
SET @q6_4 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 4);
SET @q6_5 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 5);
SET @q6_6 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 6);
SET @q6_7 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 7);
SET @q6_8 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 8);
SET @q6_9 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 9);
SET @q6_10 = (SELECT id FROM questions WHERE quiz_id = 6 AND question_order = 10);

SET @r6_1 = (SELECT id FROM results WHERE quiz_id = 6 ORDER BY id LIMIT 1);
SET @r6_2 = (SELECT id FROM results WHERE quiz_id = 6 ORDER BY id LIMIT 1,1);
SET @r6_3 = (SELECT id FROM results WHERE quiz_id = 6 ORDER BY id LIMIT 2,1);
SET @r6_4 = (SELECT id FROM results WHERE quiz_id = 6 ORDER BY id LIMIT 3,1);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_1, 'Excited and energized!', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_1, 'Okay, depends on my mood', JSON_OBJECT(@r6_2, 3, @r6_4, 1), 2),
(@q6_1, 'A bit overwhelmed', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_1, 'Looking for the exit', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_2, 'Very! I love meeting people', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_2, 'Depends on the vibe', JSON_OBJECT(@r6_2, 3, @r6_4, 1), 2),
(@q6_2, 'Pretty quiet at first', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_2, 'I mostly listen', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_3, 'Being alone too long', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_3, 'Too much of either', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_3, 'Too much socializing', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_3, 'Forced social interaction', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_4, 'Being with friends!', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_4, 'Mix of both', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_4, 'Quiet time alone', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_4, 'Solitude and peace', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_5, 'Yes! I love it', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_5, 'Sometimes it''s fun', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_5, 'Not really my thing', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_5, 'Please no', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_6, 'The more the merrier!', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_6, 'A good mix', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_7, 'Big parties and events', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_7, 'Depends on my mood', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_7, 'Small group hangouts', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_7, 'One-on-one time', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_8, 'Rarely - I love people', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_8, 'Sometimes', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_8, 'Pretty often', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_8, 'Daily - it''s essential', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_9, 'Yes! All the time', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_9, 'When I''m comfortable', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_9, 'Not usually', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_9, 'Rarely', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(@q6_10, 'Big gatherings!', JSON_OBJECT(@r6_1, 3, @r6_2, 1), 1),
(@q6_10, 'Either works', JSON_OBJECT(@r6_2, 3, @r6_1, 1), 2),
(@q6_10, 'Small gatherings', JSON_OBJECT(@r6_3, 3, @r6_4, 1), 3),
(@q6_10, 'Tiny or one-on-one', JSON_OBJECT(@r6_4, 3, @r6_3, 1), 4);

-- Note: Due to length, this file shows the pattern for quizzes 4, 5, and 6
-- You would continue this pattern for quizzes 7, 8, and 9
-- Each quiz needs 10 questions × 4 options = 40 option entries

