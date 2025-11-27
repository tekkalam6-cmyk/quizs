<?php
http_response_code(404);
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - QuizVibe</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-page" style="padding: 60px 20px;">
                    <h1 class="gradient-text" style="font-size: 120px; font-weight: 800;">404</h1>
                    <h2 class="mb-3">Oops! Page Not Found</h2>
                    <p class="lead text-muted mb-4">
                        The page you're looking for doesn't exist or has been moved.
                    </p>
                    
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="index.php" class="btn btn-gradient btn-lg">
                            <i class="fas fa-home"></i> Go Home
                        </a>
                        <a href="quizzes.php" class="btn btn-outline btn-lg">
                            <i class="fas fa-list"></i> Browse Quizzes
                        </a>
                    </div>
                    
                    <div class="mt-5">
                        <p class="text-muted">Or try one of these popular quizzes:</p>
                        <div class="d-flex gap-2 justify-content-center flex-wrap mt-3">
                            <?php
                            $popularQuizzes = getPopularQuizzes(3);
                            foreach ($popularQuizzes as $quiz):
                            ?>
                            <a href="quiz.php?id=<?php echo $quiz['id']; ?>" class="btn btn-sm btn-outline">
                                <?php echo htmlspecialchars($quiz['title']); ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
