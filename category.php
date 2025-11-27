<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$categoryId = $_GET['id'] ?? null;

if (!$categoryId) {
    header('Location: index.php');
    exit;
}

$category = getCategoryById($categoryId);
$quizzes = getQuizzesByCategory($categoryId);

if (!$category) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category['name']); ?> Quizzes - QuizVibe</title>
    <meta name="description" content="<?php echo htmlspecialchars($category['description']); ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <!-- Category Header -->
        <div class="text-center mb-5">
            <div class="category-icon-large mb-3" 
                 style="background: <?php echo $category['background_color']; ?>; color: <?php echo $category['color']; ?>;">
                <i class="<?php echo $category['icon']; ?>"></i>
            </div>
            <h1 class="gradient-text"><?php echo htmlspecialchars($category['name']); ?></h1>
            <p class="lead text-muted"><?php echo htmlspecialchars($category['description']); ?></p>
            <p class="text-muted">
                <i class="fas fa-list"></i> <?php echo count($quizzes); ?> quizzes available
            </p>
        </div>

        <!-- Quizzes Grid -->
        <?php if (empty($quizzes)): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h3>No quizzes yet</h3>
            <p class="text-muted">Check back soon for new quizzes in this category!</p>
            <a href="index.php" class="btn btn-gradient mt-3">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($quizzes as $quiz): ?>
            <div class="col-md-6 col-lg-4">
                <div class="quiz-card">
                    <div class="quiz-thumbnail">
                        <img src="<?php echo htmlspecialchars($quiz['thumbnail_url']); ?>" 
                             alt="<?php echo htmlspecialchars($quiz['title']); ?>">
                    </div>
                    <div class="quiz-content">
                        <h3 class="quiz-title"><?php echo htmlspecialchars($quiz['title']); ?></h3>
                        <p class="quiz-description"><?php echo htmlspecialchars($quiz['description']); ?></p>
                        <div class="quiz-meta">
                            <span class="quiz-plays">
                                <i class="fas fa-play-circle"></i> <?php echo formatNumber($quiz['play_count']); ?> plays
                            </span>
                        </div>
                        <a href="quiz.php?id=<?php echo $quiz['id']; ?>" class="btn btn-primary btn-block">
                            Take Quiz <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Back to Categories -->
        <div class="text-center mt-5">
            <a href="categories.php" class="btn btn-outline">
                <i class="fas fa-th"></i> View All Categories
            </a>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>

<style>
.category-icon-large {
    width: 120px;
    height: 120px;
    border-radius: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
    margin: 0 auto;
}
</style>
