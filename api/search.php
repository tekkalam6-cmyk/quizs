<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/functions.php';

$query = $_GET['q'] ?? '';

if (strlen($query) < 2) {
    echo json_encode(['suggestions' => []]);
    exit;
}

$results = searchQuizzes($query, 5);

$suggestions = array_map(function($quiz) {
    return [
        'id' => $quiz['id'],
        'title' => $quiz['title'],
        'description' => $quiz['description'],
        'thumbnail_url' => $quiz['thumbnail_url'],
        'category' => $quiz['category_name']
    ];
}, $results);

echo json_encode(['suggestions' => $suggestions]);
?>
