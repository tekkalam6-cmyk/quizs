<?php
/**
 * Auto-Fix Script for Quiz Display Issues
 * This script will automatically fix common problems
 */

require_once 'config/database.php';

$conn = getDBConnection();
$fixes = [];
$errors = [];

echo "<h2>Quiz Display Auto-Fix Tool</h2>";
echo "<hr>";

// Fix 1: Activate all quizzes
try {
    $stmt = $conn->query("UPDATE quizzes SET is_active = 1 WHERE is_active = 0");
    $affected = $stmt->rowCount();
    if ($affected > 0) {
        $fixes[] = "✓ Activated $affected inactive quizzes";
    } else {
        $fixes[] = "✓ All quizzes already active";
    }
} catch (Exception $e) {
    $errors[] = "✗ Failed to activate quizzes: " . $e->getMessage();
}

// Fix 2: Update category quiz counts
try {
    $conn->exec("
        UPDATE categories c
        SET quiz_count = (
            SELECT COUNT(*) FROM quizzes q 
            WHERE q.category_id = c.id AND q.is_active = TRUE
        )
    ");
    $fixes[] = "✓ Updated category quiz counts";
} catch (Exception $e) {
    $errors[] = "✗ Failed to update category counts: " . $e->getMessage();
}

// Fix 3: Check for quizzes without questions
try {
    $stmt = $conn->query("
        SELECT q.id, q.title
        FROM quizzes q
        LEFT JOIN questions qs ON q.id = qs.quiz_id
        WHERE q.is_active = TRUE
        GROUP BY q.id
        HAVING COUNT(qs.id) = 0
    ");
    $incomplete = $stmt->fetchAll();
    
    if (empty($incomplete)) {
        $fixes[] = "✓ All quizzes have questions";
    } else {
        $errors[] = "✗ Found " . count($incomplete) . " quizzes without questions:";
        foreach ($incomplete as $quiz) {
            $errors[] = "  - Quiz #{$quiz['id']}: {$quiz['title']}";
        }
        $errors[] = "  → Solution: Re-import complete_quizzes.sql";
    }
} catch (Exception $e) {
    $errors[] = "✗ Failed to check questions: " . $e->getMessage();
}

// Fix 4: Check for questions without options
try {
    $stmt = $conn->query("
        SELECT qs.id, qs.text, q.title as quiz_title
        FROM questions qs
        JOIN quizzes q ON qs.quiz_id = q.id
        LEFT JOIN options o ON qs.id = o.question_id
        WHERE q.is_active = TRUE
        GROUP BY qs.id
        HAVING COUNT(o.id) = 0
        LIMIT 10
    ");
    $noOptions = $stmt->fetchAll();
    
    if (empty($noOptions)) {
        $fixes[] = "✓ All questions have options";
    } else {
        $errors[] = "✗ Found " . count($noOptions) . " questions without options";
        foreach ($noOptions as $q) {
            $errors[] = "  - Question #{$q['id']} in '{$q['quiz_title']}'";
        }
        $errors[] = "  → Solution: Run fix_quiz_options.sql";
    }
} catch (Exception $e) {
    $errors[] = "✗ Failed to check options: " . $e->getMessage();
}

// Fix 5: Verify results exist for quizzes
try {
    $stmt = $conn->query("
        SELECT q.id, q.title
        FROM quizzes q
        LEFT JOIN results r ON q.id = r.quiz_id
        WHERE q.is_active = TRUE
        GROUP BY q.id
        HAVING COUNT(r.id) = 0
    ");
    $noResults = $stmt->fetchAll();
    
    if (empty($noResults)) {
        $fixes[] = "✓ All quizzes have results";
    } else {
        $errors[] = "✗ Found " . count($noResults) . " quizzes without results:";
        foreach ($noResults as $quiz) {
            $errors[] = "  - Quiz #{$quiz['id']}: {$quiz['title']}";
        }
        $errors[] = "  → Solution: Re-import complete_quizzes.sql";
    }
} catch (Exception $e) {
    $errors[] = "✗ Failed to check results: " . $e->getMessage();
}

// Display results
echo "<h3 style='color: green;'>Fixes Applied:</h3>";
echo "<ul>";
foreach ($fixes as $fix) {
    echo "<li>$fix</li>";
}
echo "</ul>";

if (!empty($errors)) {
    echo "<h3 style='color: red;'>Issues Found:</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    
    echo "<hr>";
    echo "<h3>Recommended Actions:</h3>";
    echo "<ol>";
    echo "<li>Backup your database</li>";
    echo "<li>Re-import SQL files in this order:";
    echo "<ul>";
    echo "<li><code>database.sql</code> (if starting fresh)</li>";
    echo "<li><code>complete_quizzes.sql</code></li>";
    echo "<li><code>fix_quiz_options.sql</code></li>";
    echo "</ul></li>";
    echo "<li>Run this script again to verify</li>";
    echo "</ol>";
} else {
    echo "<h3 style='color: green;'>✓ All checks passed! Your quizzes should display correctly.</h3>";
    echo "<p><a href='index.php'>Go to Homepage</a> | <a href='quizzes.php'>View All Quizzes</a></p>";
}

// Display summary stats
echo "<hr>";
echo "<h3>Database Summary:</h3>";

$stats = [];

$stmt = $conn->query("SELECT COUNT(*) as count FROM quizzes WHERE is_active = TRUE");
$stats['Active Quizzes'] = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM questions");
$stats['Total Questions'] = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM options");
$stats['Total Options'] = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM results");
$stats['Total Results'] = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM categories");
$stats['Categories'] = $stmt->fetch()['count'];

echo "<table border='1' cellpadding='10'>";
foreach ($stats as $label => $value) {
    echo "<tr><td><strong>$label:</strong></td><td>$value</td></tr>";
}
echo "</table>";

?>

<style>
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2, h3 {
    color: #333;
}
ul, ol {
    line-height: 1.8;
}
code {
    background: #e0e0e0;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
}
table {
    background: white;
    border-collapse: collapse;
    width: 100%;
    margin: 20px 0;
}
td {
    padding: 10px;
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
