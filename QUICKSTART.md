# ⚡ Quick Start Guide

Get your viral quiz website running in 5 minutes!

## 🚀 Installation (5 Steps)

### Step 1: Upload Files
Upload all files to your web server via FTP or cPanel File Manager.

### Step 2: Create Database
```sql
CREATE DATABASE viral_quiz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 3: Configure Database
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'viral_quiz');
```

### Step 4: Run Installer
Visit: `http://yoursite.com/install.php`

Wait for:
- ✅ Tables created
- ✅ Categories seeded
- ✅ Sample quizzes added

### Step 5: Secure Installation
**Delete or rename `install.php`** after installation!

## ✅ You're Done!

Visit your website and you'll see:
- Beautiful homepage with gradient design
- 7 quiz categories
- 3 sample quizzes ready to take
- Full social sharing functionality

## 🎯 What You Get

### Pages Ready to Use:
- **Homepage** - `index.php`
- **All Quizzes** - `quizzes.php`
- **Categories** - `categories.php`
- **Search** - `search.php`
- **About** - `about.php`
- **Privacy** - `privacy.php`
- **Contact** - `contact.php`

### Features Working:
- ✅ Take quizzes
- ✅ Get personalized results
- ✅ Share on social media
- ✅ Search quizzes
- ✅ Browse by category
- ✅ Mobile responsive
- ✅ SEO optimized

## 📝 Adding Your Own Quizzes

### Option 1: Use the Database
1. Go to phpMyAdmin
2. Insert into `quizzes` table
3. Add questions to `questions` table
4. Add options to `options` table
5. Add results to `results` table

### Option 2: Use the Creator (Basic)
1. Visit `create-quiz.php`
2. Fill in quiz details
3. (Full wizard coming in Phase 2)

## 🎨 Customization

### Change Colors
Edit `assets/css/style.css`:
```css
:root {
    --gradient-purple: #8B5CF6;
    --gradient-pink: #EC4899;
    --gradient-orange: #F97316;
}
```

### Change Site Name
Edit `includes/header.php`:
```html
<a class="navbar-brand gradient-text" href="index.php">
    <i class="fas fa-sparkles"></i> YourSiteName
</a>
```

### Add Your Logo
Replace the text logo in `includes/header.php` with:
```html
<img src="assets/images/logo.png" alt="Your Site">
```

## 🔧 Common Tasks

### Update Category Quiz Counts
```php
// Run this after adding quizzes
updateCategoryQuizCounts();
```

### View Analytics
Check the `analytics_events` table in your database.

### Backup Database
```bash
mysqldump -u username -p viral_quiz > backup.sql
```

## 📱 Test Your Site

### Must-Test Features:
1. ✅ Take a complete quiz
2. ✅ Share result on WhatsApp
3. ✅ Search for a quiz
4. ✅ Browse categories
5. ✅ Test on mobile device

## 🐛 Troubleshooting

### "Database connection failed"
- Check credentials in `config/database.php`
- Verify MySQL is running
- Check database exists

### "Page not found"
- Check `.htaccess` file exists
- Verify mod_rewrite is enabled
- Check file permissions (755 for folders, 644 for files)

### Images not loading
- Check image URLs in database
- Verify images exist
- Check file permissions

## 🎉 Next Steps

1. **Add More Quizzes** - Create engaging content
2. **Customize Design** - Match your brand
3. **Set Up SSL** - Use Let's Encrypt (free)
4. **Submit Sitemap** - To Google Search Console
5. **Share on Social** - Start promoting!

## 📚 More Help

- **Full Documentation:** See `README.md`
- **Deployment Guide:** See `DEPLOYMENT.md`
- **Project Status:** See `PROJECT_STATUS.md`

## 💡 Pro Tips

1. **Use Quality Images** - High-res, aesthetic photos work best
2. **Write Catchy Titles** - Include year and question format
3. **Keep Descriptions Short** - Under 160 characters for SEO
4. **Test on Mobile** - Most users will be on phones
5. **Share Results** - Encourage users to share their results

## 🌟 Make It Viral!

### Best Practices:
- Create 10-15 quizzes to start
- Focus on popular categories (Aesthetic, Personality)
- Use trending topics
- Make results shareable and fun
- Update content regularly

### Promotion Ideas:
- Share on your social media
- Ask friends to take and share
- Post in relevant communities
- Use hashtags
- Create Instagram stories

---

**Need Help?** Check the documentation or contact your hosting support.

**Ready to Go Viral?** Start creating amazing quizzes! 🚀
