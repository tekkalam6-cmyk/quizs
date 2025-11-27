<?php
// Helper functions for the quiz website

// Get all categories
function getAllCategories() {
    $conn = getDBConnection();
    $stmt = $conn->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

// Get category by ID
function getCategoryById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get category by slug
function getCategoryBySlug($slug) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

// Get trending quizzes
function getTrendingQuizzes($limit = 6) {
    $conn = getDBConnection();
    
    // Get quizzes with most plays in last 7 days
    $sql = "SELECT q.*, c.name as category_name, c.color as category_color,
            COUNT(qs.id) as recent_plays,
            (COUNT(qs.id) > 10) as is_trending
            FROM quizzes q
            LEFT JOIN categories c ON q.category_id = c.id
            LEFT JOIN quiz_sessions qs ON q.id = qs.quiz_id 
                AND qs.completed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            WHERE q.is_active = TRUE
            GROUP BY q.id
            ORDER BY recent_plays DESC, q.play_count DESC
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get popular quizzes
function getPopularQuizzes($limit = 10) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT q.*, c.name as category_name, c.color as category_color
        FROM quizzes q
        LEFT JOIN categories c ON q.category_id = c.id
        WHERE q.is_active = TRUE
        ORDER BY q.play_count DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get quizzes by category
function getQuizzesByCategory($categoryId, $limit = null) {
    $conn = getDBConnection();
    
    $sql = "SELECT q.*, c.name as category_name, c.color as category_color
            FROM quizzes q
            LEFT JOIN categories c ON q.category_id = c.id
            WHERE q.category_id = ? AND q.is_active = TRUE
            ORDER BY q.play_count DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$categoryId, $limit]);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->execute([$categoryId]);
    }
    
    return $stmt->fetchAll();
}

// Get quiz by ID with all questions and options
function getQuizById($id) {
    $conn = getDBConnection();
    
    // Get quiz details
    $stmt = $conn->prepare("
        SELECT q.*, c.name as category_name, c.color as category_color
        FROM quizzes q
        LEFT JOIN categories c ON q.category_id = c.id
        WHERE q.id = ? AND q.is_active = TRUE
    ");
    $stmt->execute([$id]);
    $quiz = $stmt->fetch();
    
    if (!$quiz) {
        return null;
    }
    
    // Get questions
    $stmt = $conn->prepare("
        SELECT * FROM questions 
        WHERE quiz_id = ? 
        ORDER BY question_order
    ");
    $stmt->execute([$id]);
    $questions = $stmt->fetchAll();
    
    // Get options for each question
    foreach ($questions as &$question) {
        $stmt = $conn->prepare("
            SELECT * FROM options 
            WHERE question_id = ? 
            ORDER BY option_order
        ");
        $stmt->execute([$question['id']]);
        $question['options'] = $stmt->fetchAll();
        
        // Decode result_mapping JSON
        foreach ($question['options'] as &$option) {
            $option['result_mapping'] = json_decode($option['result_mapping'], true);
        }
    }
    
    $quiz['questions'] = $questions;
    
    // Get results
    $stmt = $conn->prepare("SELECT * FROM results WHERE quiz_id = ?");
    $stmt->execute([$id]);
    $results = $stmt->fetchAll();
    
    // Decode color_palette JSON
    foreach ($results as &$result) {
        if ($result['color_palette']) {
            $result['color_palette'] = json_decode($result['color_palette'], true);
        }
    }
    
    $quiz['results'] = $results;
    
    return $quiz;
}

// Get random quiz
function getRandomQuiz() {
    $conn = getDBConnection();
    $stmt = $conn->query("
        SELECT id FROM quizzes 
        WHERE is_active = TRUE 
        ORDER BY RAND() 
        LIMIT 1
    ");
    $result = $stmt->fetch();
    return $result ? $result['id'] : null;
}

// Calculate quiz result
function calculateQuizResult($quizId, $answers) {
    $conn = getDBConnection();
    
    // Get all results for this quiz
    $stmt = $conn->prepare("SELECT id FROM results WHERE quiz_id = ?");
    $stmt->execute([$quizId]);
    $results = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Initialize scores
    $scores = array_fill_keys($results, 0);
    
    // Calculate scores based on answers
    foreach ($answers as $questionId => $optionId) {
        $stmt = $conn->prepare("SELECT result_mapping FROM options WHERE id = ?");
        $stmt->execute([$optionId]);
        $option = $stmt->fetch();
        
        if ($option) {
            $mapping = json_decode($option['result_mapping'], true);
            foreach ($mapping as $resultId => $points) {
                if (isset($scores[$resultId])) {
                    $scores[$resultId] += $points;
                }
            }
        }
    }
    
    // Get result with highest score
    arsort($scores);
    return array_key_first($scores);
}

// Get result by ID
function getResultById($resultId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT r.*, q.title as quiz_title, q.id as quiz_id
        FROM results r
        LEFT JOIN quizzes q ON r.quiz_id = q.id
        WHERE r.id = ?
    ");
    $stmt->execute([$resultId]);
    $result = $stmt->fetch();
    
    if ($result && $result['color_palette']) {
        $result['color_palette'] = json_decode($result['color_palette'], true);
    }
    
    return $result;
}

// Save quiz session
function saveQuizSession($quizId, $resultId, $answers, $sharedPlatforms = []) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        INSERT INTO quiz_sessions (quiz_id, result_id, answers, shared_platforms, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $quizId,
        $resultId,
        json_encode($answers),
        json_encode($sharedPlatforms),
        $_SERVER['REMOTE_ADDR'] ?? null,
        $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
    
    // Increment play count
    $stmt = $conn->prepare("UPDATE quizzes SET play_count = play_count + 1 WHERE id = ?");
    $stmt->execute([$quizId]);
    
    return $conn->lastInsertId();
}

// Track share event
function trackShareEvent($quizId, $platform) {
    $conn = getDBConnection();
    
    // Update share count
    $stmt = $conn->prepare("UPDATE quizzes SET share_count = share_count + 1 WHERE id = ?");
    $stmt->execute([$quizId]);
    
    // Log analytics event
    logAnalyticsEvent('share', $quizId, ['platform' => $platform]);
}

// Log analytics event
function logAnalyticsEvent($eventName, $quizId = null, $data = []) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("
        INSERT INTO analytics_events (event_name, quiz_id, data, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $eventName,
        $quizId,
        json_encode($data),
        $_SERVER['REMOTE_ADDR'] ?? null,
        $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
}

// Search quizzes
function searchQuizzes($query, $limit = 10) {
    $conn = getDBConnection();
    
    $searchTerm = '%' . $query . '%';
    
    $stmt = $conn->prepare("
        SELECT q.*, c.name as category_name, c.color as category_color,
        CASE 
            WHEN q.title LIKE ? THEN 2
            WHEN q.description LIKE ? THEN 1
            ELSE 0
        END as relevance
        FROM quizzes q
        LEFT JOIN categories c ON q.category_id = c.id
        WHERE (q.title LIKE ? OR q.description LIKE ?) AND q.is_active = TRUE
        ORDER BY relevance DESC, q.play_count DESC
        LIMIT ?
    ");
    
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit]);
    return $stmt->fetchAll();
}

// Get related quizzes
function getRelatedQuizzes($quizId, $categoryId, $limit = 3) {
    $conn = getDBConnection();
    
    // First try to get quizzes from same category
    $stmt = $conn->prepare("
        SELECT q.*, c.name as category_name, c.color as category_color
        FROM quizzes q
        LEFT JOIN categories c ON q.category_id = c.id
        WHERE q.category_id = ? AND q.id != ? AND q.is_active = TRUE
        ORDER BY q.play_count DESC
        LIMIT ?
    ");
    $stmt->execute([$categoryId, $quizId, $limit]);
    $related = $stmt->fetchAll();
    
    // If not enough, fill with popular quizzes
    if (count($related) < $limit) {
        $remaining = $limit - count($related);
        $stmt = $conn->prepare("
            SELECT q.*, c.name as category_name, c.color as category_color
            FROM quizzes q
            LEFT JOIN categories c ON q.category_id = c.id
            WHERE q.id != ? AND q.is_active = TRUE
            ORDER BY q.play_count DESC
            LIMIT ?
        ");
        $stmt->execute([$quizId, $remaining]);
        $related = array_merge($related, $stmt->fetchAll());
    }
    
    return $related;
}

// Validate quiz title format (question + year)
function validateQuizTitle($title) {
    // Check if title contains a question mark and a year (2020-2099)
    return preg_match('/\?.*20[2-9][0-9]/', $title) === 1;
}

// Validate description length
function validateDescriptionLength($description) {
    return strlen($description) <= 160;
}

// Sanitize user input
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Format number for display
function formatNumber($number) {
    if ($number >= 1000000) {
        return round($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return round($number / 1000, 1) . 'K';
    }
    return $number;
}

// Get time ago string
function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M j, Y', $time);
    }
}

// Get recent quizzes
function getRecentQuizzes($limit = 10) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT q.*, c.name as category_name, c.color as category_color
        FROM quizzes q
        LEFT JOIN categories c ON q.category_id = c.id
        WHERE q.is_active = TRUE
        ORDER BY q.created_at DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Update category quiz counts
function updateCategoryQuizCounts() {
    $conn = getDBConnection();
    $conn->exec("
        UPDATE categories c
        SET quiz_count = (
            SELECT COUNT(*) FROM quizzes q 
            WHERE q.category_id = c.id AND q.is_active = TRUE
        )
    ");
}
?>
