<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || !isset($data['event'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$eventName = $data['event'];
$quizId = $data['data']['quiz_id'] ?? null;
$eventData = $data['data'] ?? [];

// Log the event
logAnalyticsEvent($eventName, $quizId, $eventData);

echo json_encode(['success' => true]);
?>
