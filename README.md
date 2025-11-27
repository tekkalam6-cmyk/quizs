# 🎉 Viral Quiz Website

A modern, mobile-first quiz website built with PHP, Bootstrap, and JavaScript. Features beautiful gradient designs, social sharing, and engaging personality quizzes.

## ✨ Features

- 📱 **Mobile-First Design** - Optimized for all devices
- 🎨 **Beautiful Gradients** - Vibrant purple-pink-orange color scheme
- 📊 **7 Categories** - Aesthetic, Personality, School & Study, Gaming, Friendship, Lifestyle, Fun & Random
- 🔄 **One Question Per Screen** - Focused quiz-taking experience
- 📤 **Social Sharing** - WhatsApp, Facebook, Instagram, Twitter
- 🔥 **Trending Quizzes** - See what's popular
- 🔍 **Search Functionality** - Find quizzes by keyword
- 📈 **Analytics Tracking** - Monitor quiz performance
- 🎯 **SEO Optimized** - Meta tags and Open Graph support
- 🔒 **Privacy-First** - No personal data collection

## 🚀 Quick Start

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Installation

1. **Clone or download this repository**

2. **Configure database connection**
   - Edit `config/database.php`
   - Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'viral_quiz');
   ```

3. **Create database**
   ```sql
   CREATE DATABASE viral_quiz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Run installation**
   - Navigate to `http://your-domain.com/install.php`
   - This will create all tables and seed sample data

5. **Start using the website!**
   - Visit `http://your-domain.com/`

## 📁 Project Structure

```
viral-quiz-website/
├── assets/
│   ├── css/
│   │   ├── style.css          # Main styles
│   │   └── quiz.css           # Quiz-specific styles
│   └── js/
│       └── main.js            # JavaScript functionality
├── config/
│   └── database.php           # Database configuration
├── includes/
│   ├── functions.php          # Helper functions
│   ├── header.php             # Site header
│   └── footer.php             # Site footer
├── index.php                  # Homepage
├── quiz.php                   # Quiz taking page
├── result.php                 # Results page
├── about.php                  # About page
├── privacy.php                # Privacy policy
├── random-quiz.php            # Random quiz redirect
└── install.php                # Database installer
```

## 🎨 Customization

### Colors

Edit the CSS variables in `assets/css/style.css`:

```css
:root {
    --gradient-purple: #8B5CF6;
    --gradient-pink: #EC4899;
    --gradient-orange: #F97316;
    --bg-pink: #FDF2F8;
    --bg-lavender: #F3E8FF;
}
```

### Categories

Modify categories in `install.php` in the `seedCategories()` function.

### Sample Quizzes

Add more sample quizzes in `install.php` in the `seedSampleQuizzes()` function.

## 🔧 Key Functions

### Quiz Management
- `getQuizById($id)` - Get quiz with questions and options
- `getTrendingQuizzes($limit)` - Get popular quizzes
- `getQuizzesByCategory($categoryId)` - Filter by category
- `calculateQuizResult($quizId, $answers)` - Calculate result

### Analytics
- `logAnalyticsEvent($eventName, $quizId, $data)` - Track events
- `trackShareEvent($quizId, $platform)` - Track shares
- `saveQuizSession($quizId, $resultId, $answers)` - Save completion

### Search
- `searchQuizzes($query, $limit)` - Search with relevance ranking

## 📊 Database Schema

### Main Tables
- `categories` - Quiz categories
- `quizzes` - Quiz metadata
- `questions` - Quiz questions
- `options` - Answer options
- `results` - Quiz results
- `quiz_sessions` - Completion tracking
- `analytics_events` - Event tracking

## 🌐 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## 📱 Mobile Optimization

- Minimum text size: 16px
- Minimum touch targets: 44px
- No horizontal scrolling
- Responsive images
- Fast loading times

## 🔒 Security Features

- SQL injection protection (PDO prepared statements)
- XSS prevention (htmlspecialchars)
- CSRF protection (session tokens)
- Input sanitization
- No personal data collection

## 📈 Performance

- Lazy loading images
- CSS/JS minification ready
- Database query optimization
- Redis caching support (optional)
- CDN-ready assets

## 🤝 Contributing

Feel free to submit issues and enhancement requests!

## 📄 License

This project is open source and available for personal and commercial use.

## 🎯 Roadmap

- [ ] User-generated quizzes
- [ ] Quiz creator dashboard
- [ ] Advanced analytics
- [ ] Multi-language support
- [ ] Mobile app versions
- [ ] Quiz recommendations AI

## 💡 Tips

1. **Add More Quizzes**: Create engaging quizzes with 5-8 questions
2. **Use Quality Images**: High-resolution, aesthetic images work best
3. **Write Catchy Titles**: Include year and question format
4. **Keep Descriptions Short**: Under 160 characters for SEO
5. **Test on Mobile**: Most users will be on phones

## 🐛 Troubleshooting

**Database connection error?**
- Check credentials in `config/database.php`
- Ensure MySQL is running
- Verify database exists

**Images not loading?**
- Check file permissions
- Verify image URLs are correct
- Use absolute URLs for external images

**Sharing not working?**
- Ensure proper meta tags are set
- Check Open Graph tags in result.php
- Test share URLs

## 📞 Support

For questions or issues, please create an issue in the repository.

---

Made with ❤️ for creating viral quiz experiences!
