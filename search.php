<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$query = $_GET['q'] ?? '';
$results = [];

if (strlen($query) >= 2) {
    $results = searchQuizzes($query, 20);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search: <?php echo htmlspecialchars($query); ?> - QuizVibe</title>
    <meta name="description" content="Search results for <?php echo htmlspecialchars($query); ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <div class="mb-4">
            <h1 class="gradient-text">Search Results</h1>
            <?php if ($query): ?>
            <p class="lead">Showing results for: <strong>"<?php echo htmlspecialchars($query); ?>"</strong></p>
            <p class="text-muted"><?php echo count($results); ?> quiz<?php echo count($results) !== 1 ? 'zes' : ''; ?> found</p>
            <?php endif; ?>
        </div>

        <?php if (empty($query)): ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-4x text-muted mb-3"></i>
            <h3>Enter a search term</h3>
            <p class="text-muted">Try searching for "aesthetic", "personality", or "friendship"</p>
        </div>
        <?php elseif (empty($results)): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h3>No results found</h3>
            <p class="text-muted">Try different keywords or browse our categories</p>
            <div class="mt-4">
                <h4>Popular Searches:</h4>
                <div class="d-flex gap-2 justify-content-center flex-wrap mt-3">
                    <a href="search.php?q=aesthetic" class="btn btn-outline btn-sm">Aesthetic</a>
                    <a href="search.php?q=personality" class="btn btn-outline btn-sm">Personality</a>
                    <a href="search.php?q=friendship" class="btn btn-outline btn-sm">Friendship</a>
                    <a href="search.php?q=study" class="btn btn-outline btn-sm">Study</a>
                </div>
            </div>
            <a href="index.php" class="btn btn-gradient mt-4">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($results as $quiz): ?>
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
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
