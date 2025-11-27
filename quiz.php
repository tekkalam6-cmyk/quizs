<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$quizId = $_GET['id'] ?? null;

if (!$quizId) {
    header('Location: index.php');
    exit;
}

$quiz = getQuizById($quizId);

if (!$quiz) {
    header('Location: index.php');
    exit;
}

// Track quiz start
logAnalyticsEvent('quiz_start', $quizId);

// Initialize session for this quiz
if (!isset($_SESSION['quiz_' . $quizId])) {
    $_SESSION['quiz_' . $quizId] = [
        'current_question' => 0,
        'answers' => []
    ];
}

$currentQuestionIndex = $_SESSION['quiz_' . $quizId]['current_question'];
$totalQuestions = count($quiz['questions']);

// Handle answer submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['option_id'])) {
    $questionId = $_POST['question_id'];
    $optionId = $_POST['option_id'];
    
    // Save answer
    $_SESSION['quiz_' . $quizId]['answers'][$questionId] = $optionId;
    
    // Move to next question or calculate result
    if ($currentQuestionIndex < $totalQuestions - 1) {
        $_SESSION['quiz_' . $quizId]['current_question']++;
        header('Location: quiz.php?id=' . $quizId);
        exit;
    } else {
        // Calculate result
        $resultId = calculateQuizResult($quizId, $_SESSION['quiz_' . $quizId]['answers']);
        
        // Save session
        saveQuizSession($quizId, $resultId, $_SESSION['quiz_' . $quizId]['answers']);
        
        // Clear quiz session
        unset($_SESSION['quiz_' . $quizId]);
        
        // Redirect to results
        header('Location: result.php?quiz=' . $quizId . '&result=' . $resultId);
        exit;
    }
}

$currentQuestion = $quiz['questions'][$currentQuestionIndex];
$progress = (($currentQuestionIndex + 1) / $totalQuestions) * 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($quiz['title']); ?> - QuizVibe</title>
    <meta name="description" content="<?php echo htmlspecialchars($quiz['description']); ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/quiz.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Top Ad -->
    <?php include 'includes/ads.php'; displayTopBannerAd(); ?>

    <div class="quiz-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Progress Bar -->
                    <div class="quiz-progress-container">
                        <div class="quiz-progress-info d-flex justify-content-between align-items-center">
                            <span class="question-counter">Question <?php echo $currentQuestionIndex + 1; ?> of <?php echo $totalQuestions; ?></span>
                            <span class="progress-percentage"><?php echo round($progress); ?>%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" 
                                 role="progressbar" 
                                 style="width: <?php echo $progress; ?>%"
                                 aria-valuenow="<?php echo $progress; ?>" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                    </div>

                    <!-- Question Card -->
                    <div class="question-card">
                        <h2 class="question-text">
                            <?php echo htmlspecialchars($currentQuestion['text']); ?>
                        </h2>
                        
                        <?php if ($currentQuestion['image_url']): ?>
                        <div class="question-image">
                            <img src="<?php echo htmlspecialchars($currentQuestion['image_url']); ?>" 
                                 alt="Question image">
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="options-form">
                            <input type="hidden" name="question_id" value="<?php echo $currentQuestion['id']; ?>">
                            
                            <div class="options-grid">
                                <?php foreach ($currentQuestion['options'] as $option): ?>
                                <button type="submit" 
                                        name="option_id" 
                                        value="<?php echo $option['id']; ?>"
                                        class="option-button">
                                    <?php echo htmlspecialchars($option['text']); ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </form>
                    </div>

                    <!-- Quiz Info -->
                    <div class="quiz-info text-center mt-4">
                        <p class="text-muted">
                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($quiz['category_name']); ?>
                        </p>
                    </div>

                    <!-- In-Quiz Ad -->
                    <?php if ($currentQuestionIndex == 4 || $currentQuestionIndex == 8): ?>
                        <?php displayInContentAd(); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Ad -->
    <?php displayBottomBannerAd(); ?>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Track quiz start
        trackQuizStart(<?php echo $quizId; ?>);
        
        // Add animation to options
        document.querySelectorAll('.option-button').forEach((btn, index) => {
            btn.style.animationDelay = `${index * 0.1}s`;
        });
    </script>
</body>
</html>
