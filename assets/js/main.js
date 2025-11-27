// ===================================
// Viral Quiz Website - Main JavaScript
// ===================================

// Share website functionality
function shareWebsite(platform) {
    const url = window.location.origin;
    const text = 'Check out these fun quizzes! Take a quiz and share your vibe! 💫';
    
    switch(platform) {
        case 'whatsapp':
            window.open(`https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`, '_blank');
            break;
        case 'facebook':
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
            break;
        case 'twitter':
            window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(url)}`, '_blank');
            break;
    }
    
    // Track share event
    trackEvent('share_website', { platform: platform });
}

// Copy website link to clipboard
function copyWebsiteLink() {
    const url = window.location.origin;
    
    navigator.clipboard.writeText(url).then(() => {
        showToast('Link copied to clipboard!', 'success');
    }).catch(err => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Link copied to clipboard!', 'success');
    });
    
    // Track copy event
    trackEvent('copy_website_link');
}

// Share quiz result
function shareResult(platform, quizId, resultId, resultName) {
    const url = `${window.location.origin}/result.php?quiz=${quizId}&result=${resultId}`;
    const text = `💫 I got "${resultName}" on this quiz! What's your result? Take it here →`;
    
    switch(platform) {
        case 'whatsapp':
            window.open(`https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`, '_blank');
            break;
        case 'facebook':
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
            break;
        case 'twitter':
            window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(url)}`, '_blank');
            break;
        case 'instagram':
            // For Instagram, we'll download the result card
            downloadResultCard(quizId, resultId);
            showToast('Image downloaded! Share it on Instagram with the link in your bio.', 'success');
            break;
    }
    
    // Track share event
    trackShare(quizId, platform);
}

// Copy quiz result link
function copyResultLink(quizId, resultId) {
    const url = `${window.location.origin}/result.php?quiz=${quizId}&result=${resultId}`;
    
    navigator.clipboard.writeText(url).then(() => {
        showToast('Link copied to clipboard!', 'success');
    }).catch(err => {
        const textArea = document.createElement('textarea');
        textArea.value = url;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Link copied to clipboard!', 'success');
    });
    
    trackShare(quizId, 'copy_link');
}

// Download result card for Instagram
function downloadResultCard(quizId, resultId) {
    // Create canvas for result card
    const canvas = document.createElement('canvas');
    canvas.width = 1080;
    canvas.height = 1920;
    const ctx = canvas.getContext('2d');
    
    // Get result data
    const resultName = document.querySelector('.result-name')?.textContent || '';
    const resultDescription = document.querySelector('.result-description')?.textContent || '';
    
    // Draw gradient background
    const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
    gradient.addColorStop(0, '#FDF2F8');
    gradient.addColorStop(1, '#F3E8FF');
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    
    // Draw result name
    ctx.fillStyle = '#1F2937';
    ctx.font = 'bold 72px Inter, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(resultName, canvas.width / 2, 960);
    
    // Draw website URL
    ctx.fillStyle = '#6B7280';
    ctx.font = '36px Inter, sans-serif';
    ctx.fillText(window.location.origin, canvas.width / 2, 1700);
    
    // Convert to blob and download
    canvas.toBlob((blob) => {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `quiz-result-${quizId}-${resultId}.png`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    });
}

// Show toast notification
function showToast(message, type = 'success') {
    const container = document.querySelector('.toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            container.removeChild(toast);
        }, 300);
    }, 3000);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
    return container;
}

// Track analytics events
function trackEvent(eventName, data = {}) {
    // Send to analytics endpoint
    fetch('/api/analytics.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            event: eventName,
            data: data,
            timestamp: new Date().toISOString()
        })
    }).catch(err => console.error('Analytics error:', err));
}

// Track quiz start
function trackQuizStart(quizId) {
    trackEvent('quiz_start', { quiz_id: quizId });
}

// Track quiz completion
function trackQuizComplete(quizId, resultId) {
    trackEvent('quiz_complete', { 
        quiz_id: quizId,
        result_id: resultId
    });
}

// Track share event
function trackShare(quizId, platform) {
    trackEvent('share', { 
        quiz_id: quizId,
        platform: platform
    });
}

// Search functionality
let searchTimeout;
function handleSearch(input) {
    clearTimeout(searchTimeout);
    
    const query = input.value.trim();
    if (query.length < 2) {
        hideSuggestions();
        return;
    }
    
    searchTimeout = setTimeout(() => {
        fetch(`/api/search.php?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                showSuggestions(data.suggestions);
            })
            .catch(err => console.error('Search error:', err));
    }, 300);
}

function showSuggestions(suggestions) {
    const container = document.querySelector('.search-suggestions');
    if (!container) return;
    
    if (suggestions.length === 0) {
        container.innerHTML = '<div class="no-results">No quizzes found</div>';
        container.style.display = 'block';
        return;
    }
    
    container.innerHTML = suggestions.map(quiz => `
        <a href="quiz.php?id=${quiz.id}" class="suggestion-item">
            <img src="${quiz.thumbnail_url}" alt="${quiz.title}">
            <div>
                <div class="suggestion-title">${quiz.title}</div>
                <div class="suggestion-category">${quiz.category}</div>
            </div>
        </a>
    `).join('');
    
    container.style.display = 'block';
}

function hideSuggestions() {
    const container = document.querySelector('.search-suggestions');
    if (container) {
        container.style.display = 'none';
    }
}

// Lazy load images
document.addEventListener('DOMContentLoaded', () => {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.querySelectorAll('.quiz-card, .category-card').forEach(el => {
    observer.observe(el);
});
