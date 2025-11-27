<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - QuizVibe</title>
    <meta name="description" content="Learn about QuizVibe - fun personality quizzes and aesthetic finders for entertainment.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="content-card" style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow);">
                    <h1 class="gradient-text mb-4">About QuizVibe</h1>
                    
                    <p class="lead">Welcome to QuizVibe - your destination for fun, engaging personality quizzes and aesthetic finders!</p>
                    
                    <h2 class="mt-5 mb-3">Our Purpose</h2>
                    <p>QuizVibe was created to bring joy, self-discovery, and entertainment to people around the world. We believe that quizzes are a fun way to learn more about yourself, share laughs with friends, and discover new perspectives.</p>
                    
                    <h2 class="mt-5 mb-3">What We Offer</h2>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Personality Quizzes:</strong> Discover your unique traits and characteristics</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Aesthetic Finders:</strong> Find your perfect aesthetic vibe</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Friendship Quizzes:</strong> Learn about your friendship style</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Study & School:</strong> Fun educational quizzes</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Gaming & Lifestyle:</strong> Explore your interests</li>
                    </ul>
                    
                    <div class="alert alert-info mt-5">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Important:</strong> All quizzes on QuizVibe are for entertainment purposes only. Results should not be taken as professional advice or definitive assessments of your personality or character.
                    </div>
                    
                    <h2 class="mt-5 mb-3">Share the Fun!</h2>
                    <p>We love when you share your quiz results with friends! Use our easy sharing buttons to spread the joy on WhatsApp, Facebook, Instagram, and more.</p>
                    
                    <div class="text-center mt-5">
                        <a href="index.php" class="btn btn-gradient btn-lg">
                            <i class="fas fa-play"></i> Start Taking Quizzes
                        </a>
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
