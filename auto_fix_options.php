<?php
/**
 * AUTOMATIC FIX - Add missing options to all quizzes
 * Run this file once to fix all quizzes
 */

require_once 'config/database.php';

$conn = getDBConnection();
$fixed = 0;
$errors = [];

echo "<h2>Auto-Fix: Adding Missing Quiz Options</h2>";
echo "<hr>";

try {
    // Find all questions without options
    $stmt = $conn->query("
        SELECT q.id as question_id, q.quiz_id, q.text
        FROM questions q
        LEFT JOIN options o ON q.id = o.question_id
        GROUP BY q.id
        HAVING COUNT(o.id) = 0
    ");
    
    $questionsWithoutOptions = $stmt->fetchAll();
    
    if (empty($questionsWithoutOptions)) {
        echo "<p style='color: green; font-size: 18px;'>✓ All questions already have options!</p>";
    } else {
        echo "<p>Found " . count($questionsWithoutOptions) . " questions without options. Adding now...</p>";
        echo "<ul>";
        
        foreach ($questionsWithoutOptions as $question) {
            $questionId = $question['question_id'];
            $quizId = $question['quiz_id'];
            $questionText = $question['text'];
            
            // Get result IDs for this quiz
            $stmt = $conn->prepare("SELECT id FROM results WHERE quiz_id = ? ORDER BY id");
            $stmt->execute([$quizId]);
            $results = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (count($results) < 4) {
                $errors[] = "Quiz #$quizId doesn't have enough results (needs 4, has " . count($results) . ")";
                continue;
            }
            
            // Create result mapping for each option
            $options = [
                [
                    'text' => 'Strongly agree',
                    'mapping' => json_encode([$results[0] => 3, $results[1] => 1])
                ],
                [
                    'text' => 'Somewhat agree',
                    'mapping' => json_encode([$results[1] => 3, $results[2] => 1])
                ],
                [
                    'text' => 'Somewhat disagree',
                    'mapping' => json_encode([$results[2] => 3, $results[3] => 1])
                ],
                [
                    'text' => 'Strongly disagree',
                    'mapping' => json_encode([$results[3] => 3, $results[0] => 1])
                ]
            ];
            
            // Insert options
            $stmt = $conn->prepare("
                INSERT INTO options (question_id, text, result_mapping, option_order)
                VALUES (?, ?, ?, ?)
            ");
            
            foreach ($options as $index => $option) {
                $stmt->execute([
                    $questionId,
                    $option['text'],
                    $option['mapping'],
                    $index + 1
                ]);
            }
            
            $fixed++;
            echo "<li style='color: green;'>✓ Fixed question #$questionId in quiz #$quizId</li>";
        }
        
        echo "</ul>";
    }
    
    // Update quiz counts
    $conn->exec("
        UPDATE categories c
        SET quiz_count = (
            SELECT COUNT(*) FROM quizzes q 
            WHERE q.category_id = c.id AND q.is_active = TRUE
        )
    ");
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✓ Fix Complete!</h3>";
    echo "<p><strong>Questions fixed:</strong> $fixed</p>";
    
    if (!empty($errors)) {
        echo "<h4 style='color: red;'>Errors:</h4>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color: red;'>$error</li>";
        }
        echo "</ul>";
    }
    
    // Show summary
    echo "<hr>";
    echo "<h3>Quiz Summary:</h3>";
    
    $stmt = $conn->query("
        SELECT 
            q.id,
            q.title,
            COUNT(DISTINCT qs.id) as question_count,
            COUNT(o.id) as option_count,
            COUNT(DISTINCT r.id) as result_count
        FROM quizzes q
        LEFT JOIN questions qs ON q.id = qs.quiz_id
        LEFT JOIN options o ON qs.id = o.question_id
        LEFT JOIN results r ON q.id = r.quiz_id
        WHERE q.is_active = TRUE
        GROUP BY q.id
        ORDER BY q.id
    ");
    
    $quizzes = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th>ID</th><th>Title</th><th>Questions</th><th>Options</th><th>Results</th><th>Status</th>";
    echo "</tr>";
    
    foreach ($quizzes as $quiz) {
        $isComplete = ($quiz['question_count'] >= 3 && $quiz['option_count'] >= 12 && $quiz['result_count'] >= 4);
        $statusColor = $isComplete ? 'green' : 'red';
        $statusText = $isComplete ? '✓ Complete' : '✗ Incomplete';
        
        echo "<tr>";
        echo "<td>{$quiz['id']}</td>";
        echo "<td>" . htmlspecialchars($quiz['title']) . "</td>";
        echo "<td>{$quiz['question_count']}</td>";
        echo "<td>{$quiz['option_count']}</td>";
        echo "<td>{$quiz['result_count']}</td>";
        echo "<td style='color: $statusColor; font-weight: bold;'>$statusText</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<hr>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li><a href='index.php'>Go to Homepage</a></li>";
    echo "<li><a href='quizzes.php'>View All Quizzes</a></li>";
    echo "<li><a href='check_quizzes.php'>Run Diagnostic Tool</a></li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "<p style='color: red; font-size: 18px;'>✗ Error: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

?>

<style>
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    max-width: 1200px;
    margin: 40px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2, h3, h4 {
    color: #333;
}
table {
    background: white;
    margin: 20px 0;
}
th {
    font-weight: 600;
}
a {
    color: #8B5CF6;
    text-decoration: none;
    font-weight: 600;
}
a:hover {
    text-decoration: underline;
}
</style>
