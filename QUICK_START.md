# 🚀 Quick Start Guide - ModernSite CMS

## Setup in 3 Steps (2 Minutes!)

### Step 1: Configure Database
Open `config/database.php` and update these lines:
```php
define('DB_HOST', 'localhost');      // Usually 'localhost'
define('DB_USER', 'root');            // Your MySQL username
define('DB_PASS', '');                // Your MySQL password
define('DB_NAME', 'modernsite_db');   // Database name (will be created)
```

### Step 2: Run Setup
Visit in your browser:
```
http://localhost/modernsite/config/setup.php
```

This automatically:
- ✅ Creates the database
- ✅ Creates all tables
- ✅ Inserts default content
- ✅ Creates admin account

### Step 3: Login
Visit:
```
http://localhost/modernsite/admin/login.php
```

Login with:
- **Username:** `admin`
- **Password:** `admin123`

**⚠️ IMPORTANT:** Change this password in Settings immediately!

## ✨ You're Done!

### View Your Website
```
http://localhost/modernsite/index.php
```

### Edit Content
Go to: **Admin Panel → Content**

Make changes and click **Save** - your website updates instantly! 🎉

## Quick Tips

### 1. Edit Homepage Content
- **Admin → Content** → Change hero title, subtitle, buttons
- Click **Save All Changes**
- Refresh website to see updates

### 2. Manage Features
- **Admin → Features** → Add/Edit/Delete feature cards
- Changes appear instantly on homepage

### 3. View Contact Messages
- **Admin → Messages** → See all contact form submissions

### 4. Change Password
- **Admin → Settings** → Change Password section
- Use strong password!

### 5. Check System Status
Visit: `http://localhost/modernsite/check-setup.php`

Shows if everything is working correctly.

## Common Issues & Fixes

### ❌ Database Connection Error
**Fix:** Update credentials in `config/database.php`

### ❌ Can't Login
**Fix:** Re-run `config/setup.php` to reset admin account

### ❌ Page Not Found
**Fix:** Make sure you're visiting `index.php` not `index.html`

### ❌ Changes Don't Appear
**Fix:** Clear browser cache (Ctrl+F5 or Cmd+Shift+R)

## What Can You Edit?

### ✅ Homepage Content
- Hero section title & subtitle
- Button text
- Features section heading
- About section content
- Statistics numbers
- Contact form heading
- Footer text

### ✅ Features
- Add unlimited feature cards
- Change icons, titles, descriptions
- Reorder or delete features

### ✅ Settings
- Admin password
- Email address
- System preferences

## File Structure (Simple View)

```
modernsite/
├── index.php           ← Your live website
├── admin/              ← Admin panel (login here)
│   ├── login.php
│   ├── content.php     ← Edit website content
│   ├── features.php    ← Manage features
│   └── messages.php    ← View messages
├── config/
│   ├── database.php    ← Database settings
│   └── setup.php       ← Run this once
└── check-setup.php     ← System status
```

## Need More Help?

📖 **Detailed Guides:**
- `INSTALLATION.md` - Full installation guide
- `CMS_GUIDE.md` - Complete CMS user manual
- `README.md` - Project overview

🔧 **System Check:**
```
http://localhost/modernsite/check-setup.php
```

## Next Steps

1. ✅ Change admin password
2. ✅ Customize your content
3. ✅ Add your own features
4. ✅ Style to match your brand
5. ✅ Go live!

---

**That's it!** You now have a fully functional CMS-powered website! 🎉

Start editing your content in the admin panel and see changes appear instantly on your live site.

