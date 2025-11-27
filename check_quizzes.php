<?php
// Diagnostic script to check quiz data
require_once 'config/database.php';

$conn = getDBConnection();

echo "<h2>Database Diagnostic Report</h2>";
echo "<hr>";

// Check quizzes
echo "<h3>Quizzes in Database:</h3>";
$stmt = $conn->query("SELECT id, title, category_id, is_active FROM quizzes ORDER BY id");
$quizzes = $stmt->fetchAll();

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Title</th><th>Category</th><th>Active</th><th>Questions</th><th>Options</th></tr>";

foreach ($quizzes as $quiz) {
    // Count questions
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM questions WHERE quiz_id = ?");
    $stmt->execute([$quiz['id']]);
    $questionCount = $stmt->fetch()['count'];
    
    // Count options
    $stmt = $conn->prepare("
        SELECT COUNT(*) as count 
        FROM options o
        JOIN questions q ON o.question_id = q.id
        WHERE q.quiz_id = ?
    ");
    $stmt->execute([$quiz['id']]);
    $optionCount = $stmt->fetch()['count'];
    
    $status = ($questionCount > 0 && $optionCount > 0) ? '✓' : '✗';
    $color = ($questionCount > 0 && $optionCount > 0) ? 'green' : 'red';
    
    echo "<tr style='color: $color'>";
    echo "<td>{$quiz['id']}</td>";
    echo "<td>{$quiz['title']}</td>";
    echo "<td>{$quiz['category_id']}</td>";
    echo "<td>" . ($quiz['is_active'] ? 'Yes' : 'No') . "</td>";
    echo "<td>{$questionCount}</td>";
    echo "<td>{$optionCount}</td>";
    echo "</tr>";
}

echo "</table>";

// Check for quizzes with missing options
echo "<hr>";
echo "<h3>Quizzes with Issues:</h3>";

$stmt = $conn->query("
    SELECT q.id, q.title, 
           (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as question_count,
           (SELECT COUNT(*) FROM options o 
            JOIN questions qs ON o.question_id = qs.id 
            WHERE qs.quiz_id = q.id) as option_count
    FROM quizzes q
    WHERE q.is_active = TRUE
    HAVING question_count = 0 OR option_count = 0
");

$issues = $stmt->fetchAll();

if (empty($issues)) {
    echo "<p style='color: green;'>✓ All active quizzes have questions and options!</p>";
} else {
    echo "<ul>";
    foreach ($issues as $issue) {
        echo "<li style='color: red;'>";
        echo "Quiz #{$issue['id']}: {$issue['title']} - ";
        echo "Questions: {$issue['question_count']}, Options: {$issue['option_count']}";
        echo "</li>";
    }
    echo "</ul>";
}

// Check categories
echo "<hr>";
echo "<h3>Categories:</h3>";
$stmt = $conn->query("SELECT id, name, quiz_count FROM categories ORDER BY id");
$categories = $stmt->fetchAll();

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Quiz Count</th></tr>";
foreach ($categories as $cat) {
    echo "<tr>";
    echo "<td>{$cat['id']}</td>";
    echo "<td>{$cat['name']}</td>";
    echo "<td>{$cat['quiz_count']}</td>";
    echo "</tr>";
}
echo "</table>";

?>
