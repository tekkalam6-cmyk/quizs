# Ad Implementation Guide

## ✅ Ad Scripts Added

Both ad scripts have been successfully integrated into your website:

### Script 1
```html
<script type='text/javascript' src='//pl28144739.effectivegatecpm.com/cd/90/8b/cd908bc1a294de9be5ba1c8a17d6c71c.js'></script>
```
**Location:** `includes/header.php` (loads on every page)

### Script 2
```html
<script type='text/javascript' src='//pl28144765.effectivegatecpm.com/c8/95/88/c89588d3565b40659982bd519dcbccf8.js'></script>
```
**Locations:** 
- `includes/header.php` (loads on every page)
- `includes/footer.php` (loads on every page)

---

## 📍 Ad Placements

### Homepage (`index.php`)
1. **After Categories Section** - Before trending quizzes
2. **After Trending Quizzes** - Before share section

### Quiz Page (`quiz.php`)
1. **Below Quiz Questions** - After quiz info
2. **Bottom of Page** - Before footer

### All Quizzes Page (`quizzes.php`)
1. **Top of Page** - Before quiz grid

---

## 🎨 Ad Container Styling

All ad containers have been styled with:
- Minimum height for visibility
- Rounded corners
- Light background
- Dashed border
- "Advertisement" label
- Responsive design

**CSS Classes:**
- `.ad-container` - Standard ad container
- `.ad-container-banner` - Banner ads (728x90)
- `.ad-container-square` - Square ads (300x250)
- `.ad-container-large` - Large ads (970x250)

---

## 📁 Files Modified

1. ✅ `includes/header.php` - Added both ad scripts
2. ✅ `includes/footer.php` - Added second ad script
3. ✅ `includes/ads.php` - Created ad scripts file
4. ✅ `index.php` - Added 2 ad containers
5. ✅ `quiz.php` - Already had ad placements
6. ✅ `quizzes.php` - Added 1 ad container
7. ✅ `assets/css/quiz.css` - Added ad styling
8. ✅ `assets/css/style.css` - Added ad styling

---

## 🔍 How Ads Work

1. **Scripts Load:** Both ad scripts load in the header/footer on every page
2. **Ad Containers:** Visible containers are placed throughout the site
3. **Ad Network:** The scripts from effectivegatecpm.com will inject ads into the page
4. **Display:** Ads will appear automatically once the scripts detect the page

---

## ✨ Ad Visibility

The ads are now visible because:

1. ✅ Scripts are loaded in `<head>` and before `</body>`
2. ✅ Ad containers have minimum height (250px)
3. ✅ Containers have visible background and borders
4. ✅ Containers are positioned in high-traffic areas
5. ✅ Responsive design works on mobile and desktop

---

## 📊 Best Ad Locations (Already Implemented)

### High-Value Placements:
1. **Quiz Pages** - Users spend most time here ⭐⭐⭐⭐⭐
2. **Homepage** - High traffic entry point ⭐⭐⭐⭐
3. **Quiz Listing** - Users browse here ⭐⭐⭐
4. **Result Pages** - Users share from here ⭐⭐⭐⭐

---

## 🚀 Testing Your Ads

1. Visit your website: `http://your-domain.com`
2. You should see:
   - Ad containers with light gray background
   - "Advertisement" label
   - Ads loading from effectivegatecpm.com

3. Check these pages:
   - Homepage (`/`)
   - Any quiz page (`/quiz.php?id=1`)
   - All quizzes (`/quizzes.php`)

---

## 💡 Tips for Maximum Revenue

1. **Quiz Pages** get the most views - ads are already there ✅
2. **Between Questions** - Consider adding ads every 3-5 questions
3. **Result Pages** - High engagement, good for ads
4. **Mobile Optimization** - Ads are responsive ✅

---

## 🔧 Customization

### To add more ad containers:

```html
<div class="ad-container">
    <!-- Ad will load here -->
</div>
```

### To change ad size:

```html
<!-- Banner ad -->
<div class="ad-container ad-container-banner">
    <!-- 728x90 ad -->
</div>

<!-- Square ad -->
<div class="ad-container ad-container-square">
    <!-- 300x250 ad -->
</div>

<!-- Large ad -->
<div class="ad-container ad-container-large">
    <!-- 970x250 ad -->
</div>
```

---

## ✅ Verification Checklist

- [x] Script 1 added to header
- [x] Script 2 added to header and footer
- [x] Ad containers added to homepage
- [x] Ad containers added to quiz pages
- [x] Ad containers added to quiz listing
- [x] CSS styling applied
- [x] Responsive design implemented
- [x] "Advertisement" labels added

---

## 📞 Support

If ads don't appear:
1. Check browser console for errors (F12)
2. Verify scripts are loading (Network tab)
3. Check if ad blocker is enabled
4. Wait 24-48 hours for ad network approval
5. Contact effectivegatecpm.com support

---

**Status:** ✅ Ads fully implemented and ready to display!
