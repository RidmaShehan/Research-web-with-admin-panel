# Installation Guide - ModernSite Admin Panel

This guide will help you set up the website with the admin panel on your local server or hosting.

## 📋 Requirements

Before you begin, ensure you have:
- **PHP 7.4+** installed
- **MySQL 5.7+** or **MariaDB 10.2+**
- **Apache** or **Nginx** web server
- **phpMyAdmin** (optional but recommended)

## 🚀 Quick Start (Local Development)

### Step 1: Install XAMPP/WAMP/MAMP

Download and install one of these:
- **XAMPP**: https://www.apachefriends.org/ (Windows, Mac, Linux)
- **WAMP**: https://www.wampserver.com/ (Windows)
- **MAMP**: https://www.mamp.info/ (Mac, Windows)

### Step 2: Copy Files

1. Copy all project files to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\modernsite\` (Windows) or `/Applications/XAMPP/htdocs/modernsite/` (Mac)
   - **WAMP**: `C:\wamp64\www\modernsite\`
   - **MAMP**: `/Applications/MAMP/htdocs/modernsite/`

### Step 3: Start Services

1. Open XAMPP/WAMP/MAMP Control Panel
2. Start **Apache** and **MySQL** services
3. Wait for services to turn green/running

### Step 4: Configure Database

1. Open `config/database.php` in a text editor
2. Update these settings (usually default for local):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Empty for XAMPP/WAMP
   define('DB_NAME', 'modernsite_db');
   ```

### Step 5: Run Setup Script

1. Open your web browser
2. Navigate to: `http://localhost/modernsite/config/setup.php`
3. You should see success messages
4. The database and tables will be created automatically

### Step 6: Access the Website

**Frontend:**
- URL: `http://localhost/modernsite/index.html`

**Admin Panel:**
- URL: `http://localhost/modernsite/admin/login.php`
- Username: `admin`
- Password: `admin123`

### Step 7: Change Default Password

⚠️ **IMPORTANT:** Change the default password immediately!

1. Login to admin panel
2. Go to Settings
3. Change your password

## 🌐 Production Server Installation

### Step 1: Upload Files

Upload all files to your hosting server using:
- FTP/SFTP (FileZilla, Cyberduck)
- cPanel File Manager
- Git deployment

### Step 2: Create Database

Using phpMyAdmin or cPanel:

1. Create a new database: `modernsite_db`
2. Create a new MySQL user
3. Grant all privileges to the user for that database
4. Note down the credentials

### Step 3: Update Configuration

Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');  // Or your host IP
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'modernsite_db');
```

### Step 4: Run Setup

Navigate to: `https://yourdomain.com/config/setup.php`

### Step 5: Secure Setup File

After setup is complete:
1. Delete or rename `config/setup.php`
2. Or move it outside the public directory

## 🔧 Troubleshooting

### Database Connection Error

**Problem:** "Connection failed" error

**Solutions:**
1. Check database credentials in `config/database.php`
2. Ensure MySQL service is running
3. Verify database name is correct
4. Check if user has proper permissions

### Cannot Login to Admin Panel

**Problem:** Login page shows "Invalid username or password"

**Solutions:**
1. Check if setup.php ran successfully
2. Verify admin user exists in database:
   ```sql
   SELECT * FROM admins;
   ```
3. Clear browser cookies and cache
4. Try password reset (see below)

### 404 Error - Page Not Found

**Problem:** Admin pages show 404 errors

**Solutions:**
1. Check if files are uploaded correctly
2. Verify file permissions (755 for directories, 644 for files)
3. Check .htaccess file is uploaded
4. Enable mod_rewrite in Apache

### Contact Form Not Working

**Problem:** Form submission fails

**Solutions:**
1. Check `api/contact.php` exists
2. Verify file permissions
3. Check browser console for errors
4. Test with browser developer tools (Network tab)

### Session Errors

**Problem:** "Session could not be started" error

**Solutions:**
1. Check PHP session is enabled
2. Verify session save path has write permissions:
   ```php
   echo session_save_path();
   ```
3. Create sessions directory if needed

## 🔐 Security Checklist

Before going live, ensure:

- [ ] Changed default admin password
- [ ] Updated database credentials
- [ ] Deleted or secured `config/setup.php`
- [ ] Set proper file permissions
- [ ] Enabled HTTPS/SSL
- [ ] Updated PHP to latest version
- [ ] Disabled PHP error display in production
- [ ] Regular database backups enabled

## 📝 Manual Password Reset

If you forget admin password:

1. Open phpMyAdmin
2. Select your database
3. Open `admins` table
4. Find your admin user
5. Update password field with:
   ```sql
   UPDATE admins 
   SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
   WHERE username = 'admin';
   ```
   This sets password to: `password`
6. Login and change it immediately

## 🎯 Testing the Installation

Test these features:

1. **Frontend:**
   - [ ] Homepage loads
   - [ ] Navigation works
   - [ ] Contact form submits
   - [ ] Animations work
   - [ ] Responsive on mobile

2. **Admin Panel:**
   - [ ] Can login
   - [ ] Dashboard shows statistics
   - [ ] Can view messages
   - [ ] Can add/edit/delete features
   - [ ] Can logout

## 📞 Common Questions

**Q: Can I change the database name?**
A: Yes, update `DB_NAME` in `config/database.php` and run setup again.

**Q: How do I add more admin users?**
A: Use phpMyAdmin or run this SQL:
```sql
INSERT INTO admins (username, password, email) 
VALUES ('newadmin', PASSWORD('yourpassword'), 'email@example.com');
```

**Q: Where are uploaded files stored?**
A: This version doesn't handle file uploads yet. You can add this feature later.

**Q: Can I customize the design?**
A: Yes! Edit `style.css` and `admin/css/admin-style.css` to change colors and styles.

## 🛠 Development Tools

Recommended tools for development:
- **VS Code** with PHP and MySQL extensions
- **phpMyAdmin** for database management
- **Postman** for API testing
- **Chrome DevTools** for frontend debugging

## 📚 File Permissions

Recommended permissions:
```bash
Directories: 755
PHP files: 644
Config files: 640 (more restrictive)
```

Set permissions on Linux/Mac:
```bash
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod 640 config/database.php
```

## ✅ Success!

If you see:
- Frontend website displaying correctly
- Admin login page accessible
- Can login with admin/admin123
- Dashboard showing data

**Congratulations! Your installation is complete! 🎉**

---

Need help? Check the README.md file for more information.

