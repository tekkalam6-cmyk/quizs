<!-- Ad Script 1 -->
<script type='text/javascript' src='//pl28144739.effectivegatecpm.com/cd/90/8b/cd908bc1a294de9be5ba1c8a17d6c71c.js'></script>

<!-- Ad Script 2 -->
<script type='text/javascript' src='//pl28144765.effectivegatecpm.com/c8/95/88/c89588d3565b40659982bd519dcbccf8.js'></script>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand gradient-text" href="index.php">
            <i class="fas fa-sparkles"></i> QuizVibe
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="quizzes.php">All Quizzes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="categories.php">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <div class="search-container position-relative">
                        <input type="search" 
                               class="form-control" 
                               placeholder="Search quizzes..." 
                               onkeyup="handleSearch(this)"
                               style="min-width: 200px;">
                        <div class="search-suggestions"></div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
.search-container {
    position: relative;
}

.search-suggestions {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: var(--shadow-lg);
    margin-top: 8px;
    max-height: 400px;
    overflow-y: auto;
    z-index: 1000;
}

.suggestion-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    text-decoration: none;
    color: var(--text-dark);
    border-bottom: 1px solid #f3f4f6;
    transition: background 0.2s;
}

.suggestion-item:hover {
    background: var(--bg-lavender);
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-item img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}

.suggestion-title {
    font-weight: 600;
    font-size: 14px;
}

.suggestion-category {
    font-size: 12px;
    color: var(--text-gray);
}

.no-results {
    padding: 20px;
    text-align: center;
    color: var(--text-gray);
}
</style>
