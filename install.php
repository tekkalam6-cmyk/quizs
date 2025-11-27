<?php
require_once 'config/database.php';

echo "<h1>Installing Viral Quiz Website Database...</h1>";

try {
    // Initialize database tables
    echo "<p>Creating database tables...</p>";
    initializeDatabase();
    echo "<p>✓ Tables created successfully!</p>";
    
    // Seed categories
    echo "<p>Seeding categories...</p>";
    seedCategories();
    echo "<p>✓ Categories seeded successfully!</p>";
    
    // Seed sample quizzes
    echo "<p>Seeding sample quizzes...</p>";
    seedSampleQuizzes();
    echo "<p>✓ Sample quizzes seeded successfully!</p>";
    
    echo "<h2 style='color: green;'>✓ Installation completed successfully!</h2>";
    echo "<p><a href='index.php'>Go to Homepage</a></p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Installation failed!</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}

function seedCategories() {
    $conn = getDBConnection();
    
    $categories = [
        [
            'name' => 'Aesthetic',
            'slug' => 'aesthetic',
            'description' => 'Discover your aesthetic vibe and style',
            'icon' => 'fas fa-palette',
            'color' => '#8B5CF6',
            'background_color' => '#F3E8FF'
        ],
        [
            'name' => 'Personality',
            'slug' => 'personality',
            'description' => 'Learn more about your personality traits',
            'icon' => 'fas fa-user-circle',
            'color' => '#F97316',
            'background_color' => '#FFF7ED'
        ],
        [
            'name' => 'School & Study',
            'slug' => 'school-study',
            'description' => 'Fun quizzes about school and learning',
            'icon' => 'fas fa-graduation-cap',
            'color' => '#06B6D4',
            'background_color' => '#ECFEFF'
        ],
        [
            'name' => 'Gaming',
            'slug' => 'gaming',
            'description' => 'Test your gaming knowledge',
            'icon' => 'fas fa-gamepad',
            'color' => '#10B981',
            'background_color' => '#ECFDF5'
        ],
        [
            'name' => 'Friendship',
            'slug' => 'friendship',
            'description' => 'Quizzes about friends and relationships',
            'icon' => 'fas fa-heart',
            'color' => '#EC4899',
            'background_color' => '#FDF2F8'
        ],
        [
            'name' => 'Lifestyle',
            'slug' => 'lifestyle',
            'description' => 'Discover your lifestyle preferences',
            'icon' => 'fas fa-coffee',
            'color' => '#8B5CF6',
            'background_color' => '#F3E8FF'
        ],
        [
            'name' => 'Fun & Random',
            'slug' => 'fun-random',
            'description' => 'Random fun quizzes for entertainment',
            'icon' => 'fas fa-dice',
            'color' => '#F97316',
            'background_color' => '#FFF7ED'
        ]
    ];
    
    $stmt = $conn->prepare("
        INSERT INTO categories (name, slug, description, icon, color, background_color)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($categories as $category) {
        $stmt->execute([
            $category['name'],
            $category['slug'],
            $category['description'],
            $category['icon'],
            $category['color'],
            $category['background_color']
        ]);
    }
}

function seedSampleQuizzes() {
    $conn = getDBConnection();
    
    // Sample Quiz 1: Which Aesthetic Are You? (2025)
    $stmt = $conn->prepare("
        INSERT INTO quizzes (title, description, category_id, thumbnail_url, play_count)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        'Which Aesthetic Are You? (2025 Quiz)',
        'Discover your unique aesthetic vibe! Are you soft academia, dark academia, cottagecore, or something else?',
        1, // Aesthetic category
        'https://images.unsplash.com/photo-1513151233558-d860c5398176?w=800',
        1250
    ]);
    $quizId = $conn->lastInsertId();
    
    // Add questions for Quiz 1
    $questions = [
        [
            'text' => 'What\'s your ideal weekend activity?',
            'options' => [
                ['text' => 'Reading in a cozy library', 'mapping' => ['1' => 3, '2' => 1]],
                ['text' => 'Exploring nature trails', 'mapping' => ['3' => 3, '4' => 1]],
                ['text' => 'Visiting art museums', 'mapping' => ['2' => 3, '1' => 1]],
                ['text' => 'Hanging out at a cafe', 'mapping' => ['4' => 3, '3' => 1]]
            ]
        ],
        [
            'text' => 'Pick a color palette:',
            'options' => [
                ['text' => 'Warm browns and creams', 'mapping' => ['1' => 3, '3' => 1]],
                ['text' => 'Deep blacks and grays', 'mapping' => ['2' => 3, '1' => 1]],
                ['text' => 'Soft pastels and whites', 'mapping' => ['3' => 3, '4' => 1]],
                ['text' => 'Vibrant and bold colors', 'mapping' => ['4' => 3, '2' => 1]]
            ]
        ],
        [
            'text' => 'What\'s your fashion style?',
            'options' => [
                ['text' => 'Vintage and classic', 'mapping' => ['1' => 3, '2' => 1]],
                ['text' => 'Dark and mysterious', 'mapping' => ['2' => 3, '1' => 1]],
                ['text' => 'Flowy and natural', 'mapping' => ['3' => 3, '4' => 1]],
                ['text' => 'Modern and trendy', 'mapping' => ['4' => 3, '3' => 1]]
            ]
        ]
    ];
    
    foreach ($questions as $index => $question) {
        $stmt = $conn->prepare("
            INSERT INTO questions (quiz_id, text, question_order)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$quizId, $question['text'], $index + 1]);
        $questionId = $conn->lastInsertId();
        
        foreach ($question['options'] as $optIndex => $option) {
            $stmt = $conn->prepare("
                INSERT INTO options (question_id, text, result_mapping, option_order)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $questionId,
                $option['text'],
                json_encode($option['mapping']),
                $optIndex + 1
            ]);
        }
    }
    
    // Add results for Quiz 1
    $results = [
        [
            'name' => 'Soft Academia',
            'description' => 'You\'re all about cozy libraries, warm sweaters, and the pursuit of knowledge. Your aesthetic is gentle, intellectual, and timeless.',
            'image_url' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800',
            'share_message' => 'I got Soft Academia! 📚✨'
        ],
        [
            'name' => 'Dark Academia',
            'description' => 'You embrace the mysterious and intellectual. Gothic architecture, classical literature, and deep conversations are your vibe.',
            'image_url' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=800',
            'share_message' => 'I got Dark Academia! 🖤📖'
        ],
        [
            'name' => 'Cottagecore',
            'description' => 'You love nature, simplicity, and a peaceful rural life. Baking, gardening, and cozy cottages are your happy place.',
            'image_url' => 'https://images.unsplash.com/photo-1464207687429-7505649dae38?w=800',
            'share_message' => 'I got Cottagecore! 🌿🏡'
        ],
        [
            'name' => 'Modern Minimalist',
            'description' => 'Clean lines, neutral colors, and simplicity define you. You appreciate modern design and uncluttered spaces.',
            'image_url' => 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800',
            'share_message' => 'I got Modern Minimalist! ✨🤍'
        ]
    ];
    
    foreach ($results as $result) {
        $stmt = $conn->prepare("
            INSERT INTO results (quiz_id, name, description, image_url, share_message)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $quizId,
            $result['name'],
            $result['description'],
            $result['image_url'],
            $result['share_message']
        ]);
    }
    
    // Add more sample quizzes...
    addPersonalityQuiz($conn);
    addFriendshipQuiz($conn);
}

function addPersonalityQuiz($conn) {
    $stmt = $conn->prepare("
        INSERT INTO quizzes (title, description, category_id, thumbnail_url, play_count)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        'What Type of Friend Are You? (2025)',
        'Discover your friendship style! Are you the loyal supporter, the fun adventurer, or the wise advisor?',
        5, // Friendship category
        'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800',
        980
    ]);
}

function addFriendshipQuiz($conn) {
    $stmt = $conn->prepare("
        INSERT INTO quizzes (title, description, category_id, thumbnail_url, play_count)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        'Which Study Style Matches Your Brain? (2025)',
        'Find out the best way for you to learn and study! Visual, auditory, kinesthetic, or reading/writing?',
        3, // School & Study category
        'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=800',
        1450
    ]);
}
?>
