# 📊 Manual SQL Import Guide

## 🎯 Quick Import Instructions

Instead of using `install.php`, you can import the database manually using phpMyAdmin.

## 📁 File to Import

**File:** `database.sql`

This file contains:
- ✅ All 7 database tables
- ✅ 7 quiz categories with icons and colors
- ✅ 3 sample quizzes
- ✅ 3 questions for the Aesthetic quiz
- ✅ 12 answer options
- ✅ 4 quiz results
- ✅ All indexes and foreign keys

## 🚀 Import Steps

### Method 1: Using phpMyAdmin (Recommended)

1. **Login to phpMyAdmin**
   - URL: Usually `http://yoursite.com/phpmyadmin` or via cPanel
   - Or go to: `sql100.iceiy.com/phpmyadmin`

2. **Select Your Database**
   - Click on `icei_40510298_quiz` in the left sidebar

3. **Import the SQL File**
   - Click the **"Import"** tab at the top
   - Click **"Choose File"** button
   - Select `database.sql` from your computer
   - Scroll down and click **"Go"** button

4. **Wait for Success Message**
   - You should see: "Import has been successfully finished"
   - 7 tables created
   - Sample data inserted

5. **Verify Tables**
   - Click on your database name in the left sidebar
   - You should see these 7 tables:
     - ✅ categories (7 rows)
     - ✅ quizzes (3 rows)
     - ✅ questions (3 rows)
     - ✅ options (12 rows)
     - ✅ results (4 rows)
     - ✅ quiz_sessions (0 rows - will fill as users take quizzes)
     - ✅ analytics_events (0 rows - will fill as events are tracked)

### Method 2: Using SQL Query Tab

1. **Login to phpMyAdmin**
2. **Select Your Database:** `icei_40510298_quiz`
3. **Click "SQL" Tab**
4. **Open database.sql in a text editor**
5. **Copy ALL the SQL code**
6. **Paste into the SQL query box**
7. **Click "Go"**

### Method 3: Using Command Line (Advanced)

If you have SSH access:

```bash
mysql -h sql100.iceiy.com -u icei_40510298 -p icei_40510298_quiz < database.sql
# Enter password when prompted: q8DJNyLAxEWo
```

## ✅ After Import

### 1. Verify Data

Check that data was imported correctly:

**Categories:**
```sql
SELECT * FROM categories;
```
Should show 7 categories (Aesthetic, Personality, etc.)

**Quizzes:**
```sql
SELECT * FROM quizzes;
```
Should show 3 quizzes

**Questions:**
```sql
SELECT * FROM questions;
```
Should show 3 questions

### 2. Test Your Website

Visit your website and:
- ✅ Homepage should load with categories
- ✅ Click "Start a Quiz"
- ✅ Take the "Which Aesthetic Are You?" quiz
- ✅ Complete it and see your result
- ✅ Test social sharing buttons

### 3. No Need for install.php

Since you imported manually, you can:
- **Delete** `install.php` from your server
- Or **skip** running it entirely

## 📊 Database Structure

### Tables Created:

1. **categories** (7 rows)
   - Stores quiz categories with colors and icons
   
2. **quizzes** (3 rows)
   - Quiz metadata (title, description, thumbnail)
   
3. **questions** (3 rows)
   - Quiz questions
   
4. **options** (12 rows)
   - Answer options with result mapping
   
5. **results** (4 rows)
   - Quiz results with descriptions and images
   
6. **quiz_sessions** (empty)
   - Tracks completed quizzes
   
7. **analytics_events** (empty)
   - Tracks user events

### Sample Data Included:

**Quiz 1: "Which Aesthetic Are You? (2025 Quiz)"**
- Category: Aesthetic
- 3 Questions with 4 options each
- 4 Results: Soft Academia, Dark Academia, Cottagecore, Modern Minimalist
- Fully functional and ready to take!

**Quiz 2: "What Type of Friend Are You? (2025)"**
- Category: Friendship
- Ready for you to add questions

**Quiz 3: "Which Study Style Matches Your Brain? (2025)"**
- Category: School & Study
- Ready for you to add questions

## 🔧 Troubleshooting

### "Error: Table already exists"
- Drop existing tables first:
  ```sql
  DROP TABLE IF EXISTS analytics_events;
  DROP TABLE IF EXISTS quiz_sessions;
  DROP TABLE IF EXISTS options;
  DROP TABLE IF EXISTS results;
  DROP TABLE IF EXISTS questions;
  DROP TABLE IF EXISTS quizzes;
  DROP TABLE IF EXISTS categories;
  ```
- Then import again

### "Error: Foreign key constraint fails"
- Make sure you're importing in the correct order
- The SQL file is already ordered correctly
- Import the entire file at once, not in parts

### "Error: Access denied"
- Check your database credentials
- Make sure you selected the correct database
- Verify you have import permissions

### File too large
- The file is small (~10KB), should not be an issue
- If needed, increase upload limit in php.ini:
  ```
  upload_max_filesize = 50M
  post_max_size = 50M
  ```

## 🎉 Success!

After successful import:
- Your database is fully set up
- 3 sample quizzes are ready
- Users can start taking quizzes immediately
- All features are working

## 📝 Next Steps

1. **Upload your PHP files** to the server
2. **Test the website** thoroughly
3. **Add more quizzes** via phpMyAdmin or create-quiz.php
4. **Customize** the design and content
5. **Share** on social media!

## 💡 Adding More Quizzes

You can add quizzes via:
1. **phpMyAdmin** - Insert directly into tables
2. **create-quiz.php** - Use the web interface (Phase 1)
3. **SQL queries** - Write custom INSERT statements

---

**Database:** icei_40510298_quiz  
**Host:** sql100.iceiy.com  
**User:** icei_40510298  
**Password:** q8DJNyLAxEWo

**Ready to import!** 🚀
