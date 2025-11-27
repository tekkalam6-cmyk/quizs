<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$categories = getAllCategories();
$step = $_GET['step'] ?? 1;
$success = false;
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_quiz'])) {
        $title = sanitizeInput($_POST['title'] ?? '');
        $description = sanitizeInput($_POST['description'] ?? '');
        $categoryId = $_POST['category_id'] ?? null;
        
        // Validate
        if (empty($title)) {
            $errors[] = 'Quiz title is required';
        } elseif (!validateQuizTitle($title)) {
            $errors[] = 'Quiz title must be a question and include the year (e.g., "What\'s Your Style? 2025")';
        }
        
        if (empty($description)) {
            $errors[] = 'Description is required';
        } elseif (!validateDescriptionLength($description)) {
            $errors[] = 'Description must be 160 characters or less';
        }
        
        if (empty($categoryId)) {
            $errors[] = 'Please select a category';
        }
        
        // Content validation for safety
        $prohibitedPatterns = [
            '/\b(address|phone|email|location|home)\b/i',
            '/\b(relationship|dating|crush|boyfriend|girlfriend)\b/i',
            '/\b(secret|private|personal)\b/i',
        ];
        
        foreach ($prohibitedPatterns as $pattern) {
            if (preg_match($pattern, $title . ' ' . $description)) {
                $errors[] = 'Your quiz contains prohibited content. Please keep it fun and general!';
                break;
            }
        }
        
        if (empty($errors)) {
            // Store in session for next step
            $_SESSION['new_quiz'] = [
                'title' => $title,
                'description' => $description,
                'category_id' => $categoryId
            ];
            header('Location: create-quiz.php?step=2');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Your Quiz - QuizVibe</title>
    <meta name="description" content="Create your own fun quiz and share it with friends!">
    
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
                    <h1 class="gradient-text mb-4">Create Your Own Quiz</h1>
                    
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Keep it safe!</strong> Please create quizzes that are fun and appropriate for everyone. 
                        Avoid personal information, relationships, or private topics.
                    </div>
                    
                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($step == 1): ?>
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="title" class="form-label">Quiz Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   placeholder="e.g., What's Your Aesthetic? (2025)"
                                   value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                            <small class="text-muted">Must be a question and include the year</small>
                        </div>
                        
                        <div class="mb-4">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required
                                      maxlength="160" placeholder="Brief description of your quiz (max 160 characters)"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            <small class="text-muted"><span id="charCount">0</span>/160 characters</small>
                        </div>
                        
                        <div class="mb-4">
                            <label for="category_id" class="form-label">Category *</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($_POST['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="create_quiz" class="btn btn-gradient btn-lg">
                                Continue to Questions <i class="fas fa-arrow-right"></i>
                            </button>
                            <a href="index.php" class="btn btn-outline">Cancel</a>
                        </div>
                    </form>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-tools fa-4x text-muted mb-3"></i>
                        <h3>Coming Soon!</h3>
                        <p class="text-muted">The question builder is under development. Check back soon!</p>
                        <a href="index.php" class="btn btn-gradient mt-3">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Character counter
        const description = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        
        if (description && charCount) {
            description.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
            charCount.textContent = description.value.length;
        }
    </script>
</body>
</html>
