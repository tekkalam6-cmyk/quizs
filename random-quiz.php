<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$randomQuizId = getRandomQuiz();

if ($randomQuizId) {
    header('Location: quiz.php?id=' . $randomQuizId);
} else {
    header('Location: index.php');
}
exit;
?>
