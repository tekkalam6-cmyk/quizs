# Troubleshooting Guide

## Issue: Quizzes Not Showing or Display Problems

### Problem 1: Progress Bar Text Overlapping
**Symptom:** "Question 1 of 1010%" appears merged together

**Solution:** ✅ FIXED
- Updated `quiz.php` to add proper CSS classes for spacing
- Added flexbox layout with gap to `quiz.css`
- Progress text now displays correctly: "Question 1 of 10" | "10%"

### Problem 2: Some Quizzes Not Appearing

**Possible Causes:**
1. Quizzes missing questions or options in database
2. Quizzes marked as inactive (`is_active = 0`)
3. Database import incomplete

**Diagnostic Steps:**

#### Step 1: Run the Diagnostic Script
Visit: `http://your-domain.com/check_quizzes.php`

This will show:
- All quizzes in the database
- Number of questions per quiz
- Number of options per quiz
- Which quizzes have issues (marked in red)

#### Step 2: Check Database Directly
Run this SQL query:
```sql
SELECT 
    q.id,
    q.title,
    q.is_active,
    COUNT(DISTINCT qs.id) as question_count,
    COUNT(o.id) as option_count
FROM quizzes q
LEFT JOIN questions qs ON q.id = qs.quiz_id
LEFT JOIN options o ON qs.id = o.question_id
GROUP BY q.id
ORDER BY q.id;
```

#### Step 3: Verify Quiz Data
Run: `verify_quiz_data.sql` in phpMyAdmin or your SQL client

### Common Fixes

#### Fix 1: Re-import Quiz Data
If quizzes are missing questions/options:

1. Backup your database first!
2. Delete incomplete quiz data:
```sql
-- Delete quizzes without questions
DELETE FROM quizzes 
WHERE id IN (
    SELECT q.id FROM quizzes q
    LEFT JOIN questions qs ON q.id = qs.quiz_id
    WHERE qs.id IS NULL
);
```

3. Re-import the quiz data:
   - Import `database.sql` (creates structure + 3 sample quizzes)
   - Import `complete_quizzes.sql` (adds 47 more quizzes)
   - Import `fix_quiz_options.sql` (fixes any missing options)

#### Fix 2: Activate Inactive Quizzes
```sql
UPDATE quizzes SET is_active = 1 WHERE is_active = 0;
```

#### Fix 3: Update Category Quiz Counts
```sql
UPDATE categories c
SET quiz_count = (
    SELECT COUNT(*) FROM quizzes q 
    WHERE q.category_id = c.id AND q.is_active = TRUE
);
```

### Verification

After fixes, verify:
1. Visit `/quizzes.php` - should show all quizzes
2. Visit `/categories.php` - should show all categories with counts
3. Click on any quiz - should load without errors
4. Progress bar should display correctly: "Question X of Y" | "Z%"

### Still Having Issues?

Check these files:
- `config/database.php` - Verify database credentials
- `includes/functions.php` - Check `getQuizById()` function
- Browser console - Look for JavaScript errors
- PHP error log - Check for PHP errors

### Database Connection Issues

If quizzes aren't loading at all:
1. Check `config/database.php` has correct credentials
2. Verify database server is running
3. Check if database user has proper permissions
4. Test connection:
```php
<?php
require_once 'config/database.php';
try {
    $conn = getDBConnection();
    echo "✓ Database connected successfully!";
} catch (Exception $e) {
    echo "✗ Connection failed: " . $e->getMessage();
}
?>
```

## Quick Checklist

- [ ] Database credentials correct in `config/database.php`
- [ ] All SQL files imported in order (database.sql → complete_quizzes.sql → fix_quiz_options.sql)
- [ ] Quizzes have `is_active = 1`
- [ ] Each quiz has 10 questions
- [ ] Each question has 4 options
- [ ] Progress bar displays correctly
- [ ] No PHP errors in error log
- [ ] No JavaScript errors in browser console

## Need More Help?

Run the diagnostic script at `/check_quizzes.php` and share the output!
