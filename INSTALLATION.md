# ModernSite - Installation Guide

## Quick Start (5 Minutes Setup)

### Prerequisites
- Web server (Apache/Nginx) with PHP 7.4+
- MySQL/MariaDB database
- PHP extensions: mysqli, mbstring, json

### Installation Steps

#### 1. Upload Files
Upload all files to your web server directory (e.g., `/var/www/html/modernsite/` or `/htdocs/modernsite/`)

#### 2. Configure Database
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');     // Your database host
define('DB_USER', 'root');           // Your database username
define('DB_PASS', '');               // Your database password
define('DB_NAME', 'modernsite_db');  // Your database name
```

#### 3. Run Setup
Visit: `http://your-domain.com/modernsite/config/setup.php`

This will:
- ✅ Create the database
- ✅ Create all required tables
- ✅ Insert default content
- ✅ Create admin user (username: `admin`, password: `admin123`)

#### 4. Check System Status
Visit: `http://your-domain.com/modernsite/check-setup.php`

This shows:
- PHP version check
- Database connection status
- All table status
- Content verification

#### 5. Login to Admin Panel
Visit: `http://your-domain.com/modernsite/admin/login.php`

**Default Credentials:**
- Username: `admin`
- Password: `admin123`

⚠️ **IMPORTANT:** Change the default password immediately after first login!

#### 6. View Your Website
Visit: `http://your-domain.com/modernsite/index.php`

## Post-Installation

### Security Checklist
1. ✅ Change admin password
2. ✅ Update database credentials if using defaults
3. ✅ Set `DB_DEBUG` to `false` in `config/database.php` for production
4. ✅ Secure your config directory
5. ✅ Regular database backups

### Customization
1. **Edit Content**: Go to Admin → Content
2. **Manage Features**: Go to Admin → Features
3. **View Messages**: Go to Admin → Messages
4. **Site Settings**: Go to Admin → Settings

## Troubleshooting

### Database Connection Error
**Problem:** Can't connect to database

**Solutions:**
1. Check database credentials in `config/database.php`
2. Ensure MySQL/MariaDB is running
3. Verify database user has proper permissions
4. Check if the database exists

### 404 Errors
**Problem:** Pages show 404 error

**Solutions:**
1. Check if `.htaccess` is enabled
2. Verify mod_rewrite is enabled in Apache
3. Update `RewriteBase` in `.htaccess` to match your installation path
4. Access files directly: `index.php` instead of `index`

### Admin Panel Not Loading
**Problem:** Admin pages show errors

**Solutions:**
1. Run `check-setup.php` to verify system status
2. Ensure all database tables exist
3. Check PHP error logs
4. Clear browser cache and cookies

### Contact Form Not Working
**Problem:** Contact form submissions fail

**Solutions:**
1. Check `api/contact.php` is accessible
2. Verify `contact_messages` table exists
3. Check browser console for JavaScript errors
4. Test API directly: POST to `api/contact.php`

### Missing Styles/Images
**Problem:** Website looks broken

**Solutions:**
1. Check if all CSS/JS files uploaded correctly
2. Verify CDN links are accessible
3. Check browser console for 404 errors
4. Clear browser cache

## File Structure

```
modernsite/
├── index.php                 # Main website (dynamic)
├── index.html                # Old static version (can be deleted)
├── style.css                 # Website styles
├── script.js                 # Website JavaScript
├── .htaccess                 # Apache configuration
├── check-setup.php           # System status checker
│
├── admin/                    # Admin Panel
│   ├── login.php             # Admin login
│   ├── dashboard.php         # Admin dashboard
│   ├── content.php           # Content editor
│   ├── features.php          # Feature manager
│   ├── messages.php          # Message viewer
│   ├── settings.php          # Settings page
│   ├── profile.php           # User profile
│   ├── logout.php            # Logout handler
│   ├── css/
│   │   └── admin-style.css   # Admin panel styles
│   ├── js/
│   │   └── admin-script.js   # Admin panel JavaScript
│   ├── api/
│   │   ├── get-message.php   # Get message API
│   │   └── clear-visitors.php # Clear visitors API
│   └── includes/
│       ├── sidebar.php       # Admin sidebar
│       └── topbar.php        # Admin topbar
│
├── api/                      # API Endpoints
│   └── contact.php           # Contact form handler
│
├── config/                   # Configuration
│   ├── database.php          # Database connection
│   └── setup.php             # Database setup script
│
└── docs/                     # Documentation
    ├── CMS_GUIDE.md          # CMS usage guide
    ├── INSTALLATION.md       # This file
    ├── README.md             # Project overview
    └── START_HERE.md         # Quick start guide
```

## Database Tables

### `admins`
Stores admin user accounts
- id, username, password (hashed), email, created_at

### `site_content`
Stores all editable website content
- id, content_key, content_value, content_type, updated_at

### `features`
Stores feature cards
- id, title, description, icon, created_at

### `contact_messages`
Stores contact form submissions
- id, name, email, subject, message, created_at

### `visitors`
Tracks website visitors
- id, ip_address, user_agent, visited_at

## Server Requirements

### Minimum Requirements
- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Apache 2.4+ with mod_rewrite
- 50 MB disk space
- 256 MB PHP memory limit

### Recommended
- PHP 8.0+
- MySQL 8.0+ or MariaDB 10.6+
- Apache 2.4+ or Nginx 1.18+
- HTTPS/SSL certificate
- 100 MB disk space
- 512 MB PHP memory limit

### PHP Extensions Required
- mysqli
- json
- mbstring
- session
- filter

## Updating

### Content Updates
All content updates are done through the admin panel. No file editing required!

### System Updates
1. Backup your database
2. Backup `config/database.php`
3. Upload new files
4. Restore `config/database.php`
5. Check `check-setup.php`

## Support

### Getting Help
1. Check `CMS_GUIDE.md` for usage instructions
2. Run `check-setup.php` for system diagnostics
3. Check PHP error logs
4. Review browser console for JavaScript errors

### Common Issues
- **Blank Page**: Check PHP error logs, enable `display_errors` in php.ini
- **Permission Denied**: Check file permissions (755 for directories, 644 for files)
- **Session Errors**: Ensure session directory is writable
- **Database Errors**: Verify user has CREATE, SELECT, INSERT, UPDATE, DELETE permissions

## Production Deployment

### Before Going Live
1. ✅ Change all default passwords
2. ✅ Set `DB_DEBUG = false` in `config/database.php`
3. ✅ Disable `display_errors` in PHP
4. ✅ Enable HTTPS/SSL
5. ✅ Set up regular database backups
6. ✅ Configure proper file permissions
7. ✅ Remove or protect `setup.php` after setup
8. ✅ Add custom error pages (404, 500)

### Security Best Practices
- Use strong, unique passwords
- Keep PHP and MySQL updated
- Regular security audits
- Monitor error logs
- Use prepared statements (already implemented)
- Validate and sanitize all inputs (already implemented)
- Implement rate limiting for contact form
- Regular backups

## Backup & Restore

### Database Backup
```bash
mysqldump -u username -p modernsite_db > backup.sql
```

### Database Restore
```bash
mysql -u username -p modernsite_db < backup.sql
```

### Full Backup
Backup these directories:
- Database dump
- `config/database.php` (if customized)
- Any uploaded files (if you add upload functionality)

---

**Congratulations!** 🎉 Your ModernSite installation is complete!

Visit your website and start customizing your content through the admin panel.

