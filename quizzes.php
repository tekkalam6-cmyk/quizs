<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$page = $_GET['page'] ?? 1;
$perPage = 12;
$categoryFilter = $_GET['category'] ?? null;
$sortBy = $_GET['sort'] ?? 'popular'; // popular or recent

$categories = getAllCategories();

// Get quizzes based on filters
if ($categoryFilter) {
    $quizzes = getQuizzesByCategory($categoryFilter);
} else {
    if ($sortBy === 'recent') {
        $quizzes = getRecentQuizzes($perPage);
    } else {
        $quizzes = getPopularQuizzes($perPage);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Quizzes - QuizVibe</title>
    <meta name="description" content="Browse all personality quizzes, aesthetic finders, and fun quizzes.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Top Ad -->
    <?php include 'includes/ads.php'; displayTopBannerAd(); ?>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h1 class="gradient-text mb-0">All Quizzes</h1>
            
            <div class="d-flex gap-2 flex-wrap">
                <!-- Category Filter -->
                <select class="form-select" onchange="window.location.href='quizzes.php?category=' + this.value + '&sort=<?php echo $sortBy; ?>'">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $categoryFilter == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                
                <!-- Sort Filter -->
                <select class="form-select" onchange="window.location.href='quizzes.php?category=<?php echo $categoryFilter ?? ''; ?>&sort=' + this.value">
                    <option value="popular" <?php echo $sortBy === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                    <option value="recent" <?php echo $sortBy === 'recent' ? 'selected' : ''; ?>>Most Recent</option>
                </select>
            </div>
        </div>

        <!-- Ad Placement -->
        <div class="ad-container ad-container-large mb-4">
            <!-- Ad will load here -->
        </div>

        <?php if (empty($quizzes)): ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h3>No quizzes found</h3>
            <p class="text-muted">Try adjusting your filters</p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($quizzes as $quiz): ?>
            <div class="col-md-6 col-lg-4">
                <div class="quiz-card">
                    <div class="quiz-thumbnail">
                        <img src="<?php echo htmlspecialchars($quiz['thumbnail_url']); ?>" 
                             alt="<?php echo htmlspecialchars($quiz['title']); ?>">
                        <?php if ($quiz['play_count'] > 1000): ?>
                        <span class="trending-badge">
                            <i class="fas fa-fire"></i> Popular
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="quiz-content">
                        <h3 class="quiz-title"><?php echo htmlspecialchars($quiz['title']); ?></h3>
                        <p class="quiz-description"><?php echo htmlspecialchars($quiz['description']); ?></p>
                        <div class="quiz-meta">
                            <span class="quiz-category">
                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($quiz['category_name']); ?>
                            </span>
                            <span class="quiz-plays">
                                <i class="fas fa-play-circle"></i> <?php echo formatNumber($quiz['play_count']); ?>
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

        <!-- Bottom Ad -->
        <?php displayBottomBannerAd(); ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>

<style>
.quiz-category {
    font-size: 13px;
    color: var(--text-gray);
}
</style>
