<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$categories = getAllCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Categories - QuizVibe</title>
    <meta name="description" content="Browse all quiz categories - Aesthetic, Personality, School & Study, Gaming, Friendship, Lifestyle, and Fun & Random.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="gradient-text">Browse by Category</h1>
            <p class="lead text-muted">Find the perfect quiz for your mood</p>
        </div>

        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="category.php?id=<?php echo $category['id']; ?>" class="category-card" 
                   style="--category-color: <?php echo $category['color']; ?>; --category-bg: <?php echo $category['background_color']; ?>">
                    <div class="category-icon">
                        <i class="<?php echo $category['icon']; ?>"></i>
                    </div>
                    <h3 class="category-name"><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p class="category-count"><?php echo $category['quiz_count']; ?> quizzes</p>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>

<style>
.category-count {
    font-size: 12px;
    color: var(--text-gray);
    margin: 5px 0 0 0;
}
</style>
