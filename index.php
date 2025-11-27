<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get trending quizzes and categories
$trendingQuizzes = getTrendingQuizzes(6);
$categories = getAllCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take a Quiz, Share Your Vibe - Fun Personality Quizzes</title>
    <meta name="description" content="Fun personality quizzes, aesthetic finders, and more. Discover who you are and share with friends!">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/header.php'; ?>

    <!-- Top Banner Ad -->
    <?php include 'includes/ads.php'; displayTopBannerAd(); ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <p class="hero-tagline">
                        <i class="fas fa-sparkles"></i> Discover yourself through fun quizzes
                    </p>
                    <h1 class="hero-title">
                        Take a Quiz, <span class="gradient-text">Share Your Vibe</span>
                    </h1>
                    <p class="hero-description">
                        Fun personality quizzes, aesthetic finders, and more. Discover who you are and share with friends!
                    </p>
                    <div class="hero-buttons">
                        <a href="quizzes.php" class="btn btn-gradient btn-lg">
                            <i class="fas fa-play"></i> Start a Quiz
                        </a>
                        <a href="random-quiz.php" class="btn btn-outline btn-lg">
                            <i class="fas fa-shuffle"></i> Random Quiz
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">Browse by Category</h2>
            <div class="row g-4">
                <?php foreach ($categories as $category): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="category.php?id=<?php echo $category['id']; ?>" class="category-card" 
                       style="--category-color: <?php echo $category['color']; ?>; --category-bg: <?php echo $category['background_color']; ?>">
                        <div class="category-icon">
                            <i class="<?php echo $category['icon']; ?>"></i>
                        </div>
                        <h3 class="category-name"><?php echo htmlspecialchars($category['name']); ?></h3>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- In-Content Ad -->
    <?php displayInContentAd(); ?>

    <!-- Ad Placement 1 -->
    <section class="ad-section">
        <div class="container text-center">
            <div class="ad-container" id="ad-container-1">
                <!-- Ad will load here -->
            </div>
        </div>
    </section>

    <!-- Trending Quizzes Section -->
    <section class="trending-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title">Trending Quizzes</h2>
                <a href="quizzes.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div class="row g-4">
                <?php foreach ($trendingQuizzes as $quiz): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="quiz-card">
                        <div class="quiz-thumbnail">
                            <img src="<?php echo htmlspecialchars($quiz['thumbnail_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($quiz['title']); ?>">
                            <?php if ($quiz['is_trending']): ?>
                            <span class="trending-badge">
                                <i class="fas fa-fire"></i> Trending
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="quiz-content">
                            <h3 class="quiz-title"><?php echo htmlspecialchars($quiz['title']); ?></h3>
                            <p class="quiz-description"><?php echo htmlspecialchars($quiz['description']); ?></p>
                            <div class="quiz-meta">
                                <span class="quiz-plays">
                                    <i class="fas fa-play-circle"></i> <?php echo number_format($quiz['play_count']); ?> plays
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
        </div>
    </section>

    <!-- Ad Placement 2 -->
    <section class="ad-section">
        <div class="container text-center">
            <div class="ad-container" id="ad-container-2">
                <!-- Ad will load here -->
            </div>
        </div>
    </section>

    <!-- Share Section -->
    <section class="share-section">
        <div class="container text-center">
            <h2 class="section-title">Share the Fun!</h2>
            <p class="mb-4">Tell your friends about our quizzes</p>
            <div class="share-buttons">
                <a href="#" class="btn btn-social btn-whatsapp" onclick="shareWebsite('whatsapp')">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
                <a href="#" class="btn btn-social btn-facebook" onclick="shareWebsite('facebook')">
                    <i class="fab fa-facebook"></i> Facebook
                </a>
                <a href="#" class="btn btn-social btn-twitter" onclick="shareWebsite('twitter')">
                    <i class="fab fa-twitter"></i> Twitter
                </a>
                <button class="btn btn-social btn-copy" onclick="copyWebsiteLink()">
                    <i class="fas fa-link"></i> Copy Link
                </button>
            </div>
        </div>
    </section>

    <!-- Bottom Banner Ad -->
    <?php displayBottomBannerAd(); ?>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
