# 🚀 Deployment Guide - Viral Quiz Website

## Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- mod_rewrite enabled (for Apache)
- SSL certificate (recommended)

## Step-by-Step Deployment

### 1. Server Setup

#### For Shared Hosting (cPanel):
1. Upload all files via FTP or File Manager
2. Create a MySQL database
3. Note down database credentials

#### For VPS/Cloud (Ubuntu):
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Apache, PHP, MySQL
sudo apt install apache2 php php-mysql mysql-server -y

# Enable required PHP extensions
sudo apt install php-mbstring php-xml php-curl php-gd -y

# Enable mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 2. Database Configuration

1. **Create Database:**
```sql
CREATE DATABASE viral_quiz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'quiz_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON viral_quiz.* TO 'quiz_user'@'localhost';
FLUSH PRIVILEGES;
```

2. **Update config/database.php:**
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'quiz_user');
define('DB_PASS', 'your_secure_password');
define('DB_NAME', 'viral_quiz');
```

### 3. File Permissions

```bash
# Set proper permissions
chmod 755 -R /var/www/html/viral-quiz
chmod 644 /var/www/html/viral-quiz/config/database.php

# Make uploads directory writable (if you add file uploads)
mkdir uploads
chmod 755 uploads
```

### 4. Run Installation

1. Navigate to: `https://yoursite.com/install.php`
2. Wait for database tables to be created
3. Sample data will be seeded automatically
4. **IMPORTANT:** Delete or rename `install.php` after installation

### 5. Configure Domain

#### Apache Virtual Host:
```apache
<VirtualHost *:80>
    ServerName yoursite.com
    ServerAlias www.yoursite.com
    DocumentRoot /var/www/html/viral-quiz
    
    <Directory /var/www/html/viral-quiz>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/quiz_error.log
    CustomLog ${APACHE_LOG_DIR}/quiz_access.log combined
</VirtualHost>
```

#### Nginx Configuration:
```nginx
server {
    listen 80;
    server_name yoursite.com www.yoursite.com;
    root /var/www/html/viral-quiz;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\. {
        deny all;
    }
}
```

### 6. SSL Certificate (Let's Encrypt)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Get certificate
sudo certbot --apache -d yoursite.com -d www.yoursite.com

# Auto-renewal is set up automatically
```

### 7. Update Sitemap

Edit `sitemap.xml` and replace `https://yoursite.com` with your actual domain.

### 8. Performance Optimization

#### Enable PHP OPcache:
```ini
# /etc/php/7.4/apache2/php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
```

#### Enable Gzip Compression:
Already configured in `.htaccess`

#### Browser Caching:
Already configured in `.htaccess`

### 9. Security Hardening

1. **Protect config files:**
```apache
# Already in .htaccess
<FilesMatch "(config|database)\.php$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

2. **Disable directory listing:**
```apache
Options -Indexes
```

3. **Set secure headers:**
Already configured in `.htaccess`

4. **Change default database prefix (optional):**
Add prefix to all table names in `config/database.php`

### 10. Monitoring & Maintenance

#### Set up Cron Jobs:

```bash
# Update category quiz counts daily
0 2 * * * php /var/www/html/viral-quiz/cron/update-counts.php

# Clean old analytics data monthly
0 3 1 * * php /var/www/html/viral-quiz/cron/cleanup.php
```

#### Monitor Logs:
```bash
# Apache logs
tail -f /var/log/apache2/quiz_error.log

# PHP errors
tail -f /var/log/php_errors.log
```

## Post-Deployment Checklist

- [ ] Database installed successfully
- [ ] All pages load without errors
- [ ] Quiz taking flow works end-to-end
- [ ] Social sharing buttons work
- [ ] Search functionality works
- [ ] Mobile responsive on all devices
- [ ] SSL certificate installed
- [ ] Sitemap submitted to Google Search Console
- [ ] Analytics tracking works
- [ ] Contact form sends emails
- [ ] 404 page displays correctly
- [ ] Performance: Page load < 3 seconds
- [ ] Security headers configured
- [ ] Backup system in place

## Backup Strategy

### Daily Backups:
```bash
#!/bin/bash
# backup.sh
DATE=$(date +%Y%m%d)
mysqldump -u quiz_user -p'password' viral_quiz > /backups/db_$DATE.sql
tar -czf /backups/files_$DATE.tar.gz /var/www/html/viral-quiz
```

### Automated Backups:
```bash
# Add to crontab
0 1 * * * /path/to/backup.sh
```

## Troubleshooting

### Database Connection Error:
- Check credentials in `config/database.php`
- Verify MySQL is running: `sudo systemctl status mysql`
- Check user permissions

### 500 Internal Server Error:
- Check Apache error logs
- Verify `.htaccess` syntax
- Check file permissions

### Images Not Loading:
- Verify image URLs in database
- Check file permissions
- Ensure images directory exists

### Slow Performance:
- Enable OPcache
- Optimize database queries
- Add indexes to frequently queried columns
- Consider Redis for caching

## Scaling for High Traffic

### 1. Database Optimization:
```sql
-- Add indexes
CREATE INDEX idx_quiz_category ON quizzes(category_id, is_active);
CREATE INDEX idx_quiz_plays ON quizzes(play_count DESC);
CREATE INDEX idx_sessions_date ON quiz_sessions(completed_at);
```

### 2. CDN Integration:
- Use Cloudflare for static assets
- Enable Cloudflare caching
- Configure image optimization

### 3. Load Balancing:
- Set up multiple web servers
- Use MySQL replication
- Implement Redis for session storage

### 4. Caching:
```php
// Install Redis
sudo apt install redis-server php-redis

// Use Redis for trending quizzes
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);
$redis->setex('trending_quizzes', 300, json_encode($quizzes));
```

## Support

For issues or questions:
- Check error logs first
- Review this documentation
- Search for similar issues online
- Contact hosting support if needed

## Updates

To update the website:
1. Backup database and files
2. Upload new files
3. Run any database migrations
4. Clear cache if using Redis/OPcache
5. Test thoroughly

---

**Remember:** Always test changes on a staging environment before deploying to production!
