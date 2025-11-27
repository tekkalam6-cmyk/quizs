<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$quizId = $_GET['quiz'] ?? null;
$resultId = $_GET['result'] ?? null;

if (!$quizId || !$resultId) {
    header('Location: index.php');
    exit;
}

$result = getResultById($resultId);
$relatedQuizzes = getRelatedQuizzes($quizId, $result['quiz_id'], 3);

if (!$result) {
    header('Location: index.php');
    exit;
}

// Track quiz completion
logAnalyticsEvent('quiz_complete', $quizId, ['result_id' => $resultId]);

$shareUrl = 'https://' . $_SERVER['HTTP_HOST'] . '/result.php?quiz=' . $quizId . '&result=' . $resultId;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($result['name']); ?> - <?php echo htmlspecialchars($result['quiz_title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($result['description']); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $shareUrl; ?>">
    <meta property="og:title" content="I got <?php echo htmlspecialchars($result['name']); ?>!">
    <meta property="og:description" content="<?php echo htmlspecialchars($result['description']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($result['image_url']); ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo $shareUrl; ?>">
    <meta property="twitter:title" content="I got <?php echo htmlspecialchars($result['name']); ?>!">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($result['description']); ?>">
    <meta property="twitter:image" content="<?php echo htmlspecialchars($result['image_url']); ?>">
    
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

    <div class="result-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Result Card -->
                    <div class="result-card">
                        <img src="<?php echo htmlspecialchars($result['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($result['name']); ?>"
                             class="result-image">
                        
                        <div class="result-content">
                            <h1 class="result-name"><?php echo htmlspecialchars($result['name']); ?></h1>
                            <p class="result-description"><?php echo htmlspecialchars($result['description']); ?></p>
                            
                            <!-- Share Section -->
                            <div class="share-section-result">
                                <h3><i class="fas fa-share-alt"></i> Share Your Result!</h3>
                                <div class="share-buttons-result">
                                    <button class="btn btn-social btn-whatsapp" 
                                            onclick="shareResult('whatsapp', <?php echo $quizId; ?>, <?php echo $resultId; ?>, '<?php echo addslashes($result['name']); ?>')">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </button>
                                    <button class="btn btn-social btn-facebook" 
                                            onclick="shareResult('facebook', <?php echo $quizId; ?>, <?php echo $resultId; ?>, '<?php echo addslashes($result['name']); ?>')">
                                        <i class="fab fa-facebook"></i> Facebook
                                    </button>
                                    <button class="btn btn-social btn-twitter" 
                                            onclick="shareResult('twitter', <?php echo $quizId; ?>, <?php echo $resultId; ?>, '<?php echo addslashes($result['name']); ?>')">
                                        <i class="fab fa-twitter"></i> Twitter
                                    </button>
                                    <button class="btn btn-social" 
                                            style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%);"
                                            onclick="shareResult('instagram', <?php echo $quizId; ?>, <?php echo $resultId; ?>, '<?php echo addslashes($result['name']); ?>')">
                                        <i class="fab fa-instagram"></i> Instagram
                                    </button>
                                    <button class="btn btn-social btn-copy" 
                                            onclick="copyResultLink(<?php echo $quizId; ?>, <?php echo $resultId; ?>)">
                                        <i class="fas fa-link"></i> Copy Link
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="d-grid gap-3">
                                <a href="index.php" class="btn btn-gradient btn-lg">
                                    <i class="fas fa-home"></i> Take Another Quiz
                                </a>
                                <a href="quiz.php?id=<?php echo $quizId; ?>" class="btn btn-outline btn-lg">
                                    <i class="fas fa-redo"></i> Retake This Quiz
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Result Page Ad -->
                    <?php displayResultAd(); ?>

                    <!-- Related Quizzes -->
                    <?php if (!empty($relatedQuizzes)): ?>
                    <div class="related-quizzes-section">
                        <h3>You Might Also Like</h3>
                        <div class="row g-4">
                            <?php foreach ($relatedQuizzes as $relatedQuiz): ?>
                            <div class="col-md-4">
                                <div class="quiz-card">
                                    <div class="quiz-thumbnail">
                                        <img src="<?php echo htmlspecialchars($relatedQuiz['thumbnail_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($relatedQuiz['title']); ?>">
                                    </div>
                                    <div class="quiz-content">
                                        <h3 class="quiz-title"><?php echo htmlspecialchars($relatedQuiz['title']); ?></h3>
                                        <p class="quiz-description"><?php echo htmlspecialchars($relatedQuiz['description']); ?></p>
                                        <a href="quiz.php?id=<?php echo $relatedQuiz['id']; ?>" class="btn btn-primary btn-block">
                                            Take Quiz <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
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
        // Track quiz completion
        trackQuizComplete(<?php echo $quizId; ?>, <?php echo $resultId; ?>);
    </script>
</body>
</html>
