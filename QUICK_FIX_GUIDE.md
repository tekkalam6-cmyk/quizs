# Quick Fix Guide - Quiz Display Issues

## 🚀 Fast Track Solution

### Problem: Quizzes not showing or progress bar broken

### Solution: Run these 2 tools

1. **Check what's wrong:**
   ```
   http://your-domain.com/check_quizzes.php
   ```

2. **Auto-fix common issues:**
   ```
   http://your-domain.com/fix_quiz_display.php
   ```

---

## 🔧 Manual Fixes (If Needed)

### Fix 1: Activate Quizzes
```sql
UPDATE quizzes SET is_active = 1;
```

### Fix 2: Re-import Data
In phpMyAdmin, import in this order:
1. `database.sql`
2. `complete_quizzes.sql`
3. `fix_quiz_options.sql`

### Fix 3: Update Counts
```sql
UPDATE categories c
SET quiz_count = (
    SELECT COUNT(*) FROM quizzes q 
    WHERE q.category_id = c.id AND q.is_active = TRUE
);
```

---

## ✅ Verify It Works

- [ ] Visit `/quizzes.php` - See all quizzes
- [ ] Click a quiz - Loads correctly
- [ ] Progress shows: "Question 1 of 10" | "10%"
- [ ] Complete quiz - See results

---

## 📞 Quick Diagnostics

**Check database connection:**
```php
<?php
require_once 'config/database.php';
$conn = getDBConnection();
echo "Connected!";
?>
```

**Count quizzes:**
```sql
SELECT COUNT(*) FROM quizzes WHERE is_active = 1;
```

**Find broken quizzes:**
```sql
SELECT q.id, q.title
FROM quizzes q
LEFT JOIN questions qs ON q.id = qs.quiz_id
WHERE q.is_active = TRUE
GROUP BY q.id
HAVING COUNT(qs.id) = 0;
```

---

## 🎯 Expected Numbers

- **Quizzes:** 50 (3 from database.sql + 47 from complete_quizzes.sql)
- **Questions:** 500 (10 per quiz)
- **Options:** 2000 (4 per question)
- **Categories:** 7

---

## 📁 Important Files

| File | Purpose |
|------|---------|
| `check_quizzes.php` | See what's in database |
| `fix_quiz_display.php` | Auto-fix issues |
| `TROUBLESHOOTING.md` | Full guide |
| `config/database.php` | Database settings |

---

**Need more help?** Read `TROUBLESHOOTING.md` for detailed instructions.
