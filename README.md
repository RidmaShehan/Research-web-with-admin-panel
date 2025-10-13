
# ModernSite - Website with Admin Panel

A modern, responsive website with a complete admin panel built using HTML, CSS, JavaScript, Bootstrap 5, and pure PHP.

## Features

### Frontend
- Modern and responsive design
- Bootstrap 5 framework
- Smooth animations with AOS
- Contact form
- Feature showcase
- Mobile-friendly navigation

### Admin Panel
- Secure login system
- Dashboard with statistics
- Message management (CRUD)
- Feature management (CRUD)
- Content management
- Modern and intuitive interface

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- phpMyAdmin (optional)

### Setup Instructions

1. **Clone/Download the project**
   ```bash
   cd /path/to/your/project
   ```

2. **Configure Database**
   - Open `config/database.php`
   - Update the database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     define('DB_NAME', 'modernsite_db');
     ```

3. **Run Database Setup**
   - Open your browser and navigate to:
     ```
     http://localhost/config/setup.php
     ```
   - This will create the database and tables automatically
   - It will also create a default admin user

4. **Default Admin Credentials**
   - Username: `admin`
   - Password: `admin123`
   - **⚠️ IMPORTANT: Change the password after first login!**

5. **Access the Website**
   - Frontend: `http://localhost/index.html`
   - Admin Panel: `http://localhost/admin/login.php`

## Project Structure

```
├── index.html              # Main website page
├── style.css              # Main website styles
├── script.js              # Main website scripts
├── README.md              # Documentation
│
├── admin/                 # Admin panel directory
│   ├── login.php         # Admin login page
│   ├── dashboard.php     # Admin dashboard
│   ├── messages.php      # Message management
│   ├── features.php      # Feature management
│   ├── logout.php        # Logout handler
│   │
│   ├── css/
│   │   └── admin-style.css
│   │
│   ├── js/
│   │   └── admin-script.js
│   │
│   ├── includes/
│   │   ├── sidebar.php   # Sidebar component
│   │   └── topbar.php    # Topbar component
│   │
│   └── api/
│       └── get-message.php
│
├── config/                # Configuration files
│   ├── database.php      # Database connection
│   └── setup.php         # Database setup script
│
└── api/                  # Frontend API endpoints
    └── contact.php       # Contact form handler
```

## Database Tables

### admins
- id (Primary Key)
- username
- password (hashed)
- email
- created_at

### contact_messages
- id (Primary Key)
- name
- email
- subject
- message
- created_at

### features
- id (Primary Key)
- title
- description
- icon (Bootstrap icon class)
- created_at

### visitors
- id (Primary Key)
- ip_address
- user_agent
- visited_at

## Technologies Used

### Frontend
- HTML5
- CSS3
- JavaScript (ES6+)
- Bootstrap 5.3.0
- Bootstrap Icons
- AOS (Animate On Scroll)

### Backend
- Pure PHP (No frameworks)
- MySQL
- Session-based authentication

## Features Overview

### Admin Panel Features
✅ Secure login with password hashing
✅ Session management
✅ Dashboard with statistics
✅ CRUD operations for messages
✅ CRUD operations for features
✅ Responsive design
✅ Modern UI with Bootstrap 5

### Frontend Features
✅ Responsive navigation
✅ Animated hero section
✅ Feature cards
✅ Contact form with validation
✅ Smooth scrolling
✅ Mobile-friendly

## Security Features

- Password hashing using `password_hash()`
- Prepared statements to prevent SQL injection
- Session-based authentication
- Input validation and sanitization
- XSS protection with `htmlspecialchars()`

## Customization

### Changing Colors
Edit the CSS variables in `style.css` and `admin/css/admin-style.css`:
```css
:root {
    --primary-color: #6366f1;
    --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
```

### Adding New Admin Users
Run this in your MySQL console:
```sql
INSERT INTO admins (username, password, email) 
VALUES ('newadmin', PASSWORD('newpassword'), 'email@example.com');
```

## Troubleshooting

### Database Connection Error
- Check your database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify the database exists

### Login Not Working
- Clear browser cookies and cache
- Check if the admin user exists in the database
- Verify session is enabled in PHP configuration

### Contact Form Not Working
- Check `api/contact.php` permissions
- Verify database connection
- Check browser console for JavaScript errors

## Support

For issues or questions, please check:
- Database setup is complete
- PHP and MySQL services are running
- File permissions are correct
- Error logs in your server

## License

This project is open-source and available for personal and commercial use.

## Author

Created with ❤️ using modern web technologies

---

**Note:** This is a basic admin panel system. For production use, consider adding:
- CSRF protection
- Rate limiting
- Email verification
- Password reset functionality
- Two-factor authentication
- More robust error handling

