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
    <title>Privacy Policy - QuizVibe</title>
    <meta name="description" content="QuizVibe privacy policy - we don't collect personal data and all quizzes are anonymous.">
    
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
                    <h1 class="gradient-text mb-4">Privacy Policy</h1>
                    
                    <p class="text-muted">Last updated: <?php echo date('F j, Y'); ?></p>
                    
                    <div class="alert alert-success mt-4">
                        <h4><i class="fas fa-shield-alt me-2"></i> Your Privacy Matters</h4>
                        <p class="mb-0">QuizVibe is committed to protecting your privacy. We believe in keeping things simple and safe.</p>
                    </div>
                    
                    <h2 class="mt-5 mb-3">No Personal Data Collection</h2>
                    <p><strong>We do NOT collect any personal information.</strong> This means:</p>
                    <ul>
                        <li>No names</li>
                        <li>No email addresses</li>
                        <li>No phone numbers</li>
                        <li>No physical addresses</li>
                        <li>No account creation required</li>
                    </ul>
                    
                    <h2 class="mt-5 mb-3">Anonymous Quiz Participation</h2>
                    <p>All quiz participation on QuizVibe is completely anonymous. You can take quizzes, get results, and share them without ever providing any personal information.</p>
                    
                    <h2 class="mt-5 mb-3">What We Do Track</h2>
                    <p>To improve our service and understand which quizzes are popular, we collect anonymous usage data:</p>
                    <ul>
                        <li>Quiz completion counts (how many times a quiz has been taken)</li>
                        <li>Share counts (how many times results have been shared)</li>
                        <li>General analytics (page views, popular categories)</li>
                    </ul>
                    <p><strong>This data is never linked to any individual user.</strong></p>
                    
                    <h2 class="mt-5 mb-3">Cookies</h2>
                    <p>We use minimal cookies only to:</p>
                    <ul>
                        <li>Remember your quiz progress during a session</li>
                        <li>Improve website functionality</li>
                    </ul>
                    <p>These cookies do not contain any personal information and are automatically deleted when you close your browser.</p>
                    
                    <h2 class="mt-5 mb-3">Safe Content</h2>
                    <p>All quizzes on QuizVibe contain only harmless and general content. We ensure that:</p>
                    <ul>
                        <li>No sensitive personal questions are asked</li>
                        <li>Content is appropriate for all ages</li>
                        <li>Quizzes are designed for entertainment only</li>
                    </ul>
                    
                    <h2 class="mt-5 mb-3">Third-Party Sharing</h2>
                    <p>When you choose to share your quiz results on social media platforms (WhatsApp, Facebook, Instagram, etc.), you are using those platforms' sharing features. Please refer to their respective privacy policies for information on how they handle shared content.</p>
                    
                    <h2 class="mt-5 mb-3">Changes to This Policy</h2>
                    <p>We may update this privacy policy from time to time. Any changes will be posted on this page with an updated date.</p>
                    
                    <h2 class="mt-5 mb-3">Contact Us</h2>
                    <p>If you have any questions about this privacy policy, please contact us through our contact page.</p>
                    
                    <div class="text-center mt-5">
                        <a href="index.php" class="btn btn-gradient btn-lg">
                            <i class="fas fa-home"></i> Back to Home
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
