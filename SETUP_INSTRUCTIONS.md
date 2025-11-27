# 🚀 Setup Instructions for Your Quiz Website

## Your Database Information

- **Host:** sql100.iceiy.com
- **Username:** icei_40510298
- **Database Name:** icei_40510298_quiz
- **Password:** [You need to add this]

## ⚡ Quick Setup (3 Steps)

### Step 1: Add Your Database Password

Edit `config/database.php` and add your password:

```php
define('DB_PASS', 'your_password_here'); // Replace with your actual password
```

### Step 2: Upload Files

Upload all files to your web hosting via:
- FTP (FileZilla, etc.)
- cPanel File Manager
- Or your hosting control panel

### Step 3: Run Installation

Visit: `http://yoursite.com/install.php`

This will:
- ✅ Create all database tables
- ✅ Add 7 quiz categories
- ✅ Create 3 sample quizzes
- ✅ Set up everything automatically

**IMPORTANT:** Delete `install.php` after installation for security!

## 📁 File Structure to Upload

```
your-website/
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── quiz.css
│   └── js/
│       └── main.js
├── api/
│   ├── search.php
│   └── analytics.php
├── config/
│   └── database.php (with your password)
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── index.php
├── quiz.php
├── result.php
├── category.php
├── categories.php
├── quizzes.php
├── search.php
├── about.php
├── privacy.php
├── contact.php
├── create-quiz.php
├── random-quiz.php
├── 404.php
├── install.php
├── .htaccess
├── sitemap.xml
└── robots.txt
```

## 🔧 Configuration Checklist

- [ ] Add database password in `config/database.php`
- [ ] Upload all files to server
- [ ] Visit `install.php` to create tables
- [ ] Delete `install.php` after installation
- [ ] Test the website
- [ ] Update `sitemap.xml` with your domain

## 🌐 After Installation

### Test These Features:
1. ✅ Homepage loads correctly
2. ✅ Take a quiz (try "Which Aesthetic Are You?")
3. ✅ View results and share buttons
4. ✅ Browse categories
5. ✅ Search for quizzes
6. ✅ Mobile responsive (test on phone)

### Update Your Domain

Edit `sitemap.xml` and replace `https://yoursite.com` with your actual domain.

## 🎨 Customization

### Change Site Name
Edit `includes/header.php`:
```php
<a class="navbar-brand gradient-text" href="index.php">
    <i class="fas fa-sparkles"></i> YourSiteName
</a>
```

### Change Colors
Edit `assets/css/style.css`:
```css
:root {
    --gradient-purple: #8B5CF6;
    --gradient-pink: #EC4899;
    --gradient-orange: #F97316;
}
```

## 🐛 Troubleshooting

### "Database connection failed"
- Check password in `config/database.php`
- Verify database exists: `icei_40510298_quiz`
- Check if MySQL is accessible from your hosting

### "Page not found" errors
- Make sure `.htaccess` file is uploaded
- Check if mod_rewrite is enabled on your server

### Images not loading
- Check image URLs in database
- Verify file permissions (755 for folders, 644 for files)

## 📞 Need Help?

1. Check error logs in cPanel
2. Verify all files uploaded correctly
3. Test database connection
4. Contact your hosting support if needed

## 🎉 You're Ready!

Once installation is complete:
- Your website will be live
- 3 sample quizzes will be ready
- Users can start taking quizzes immediately
- Share on social media to go viral!

---

**Database Details:**
- Host: sql100.iceiy.com
- User: icei_40510298
- Database: icei_40510298_quiz
- Password: [Add in config/database.php]
