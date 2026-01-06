# Fateh Tuition Center Management System

A comprehensive web-based management system for tuition centers built with pure PHP, Bootstrap, and MySQL.

## 🎯 Features

### Admin Module
- ✅ Manage tutors (CRUD operations)
- ✅ Manage students (CRUD operations)
- ✅ Manage subjects and classes
- ✅ Assign tutors to classes
- ✅ View all attendance records
- ✅ Record and manage payments
- ✅ Generate reports

### Tutor Module
- ✅ View assigned classes
- ✅ Mark student attendance
- ✅ Upload learning materials (PDF, images)
- ✅ View class schedules
- ✅ Manage profile

### Student Module
- ✅ View enrolled subjects/classes
- ✅ View personal attendance records
- ✅ View payment history
- ✅ View class schedules
- ✅ Access learning materials

### Payment Module (Dummy)
- ✅ Admin manually records payments
- ✅ Auto-generate receipt numbers
- ✅ Track payment status
- ✅ Monthly fee reminders

## 🛠️ Technology Stack

- **Backend:** PHP 8.x (Pure PHP, no framework)
- **Frontend:** Bootstrap 5, jQuery
- **Database:** MySQL 8.x
- **Architecture:** MVC-like pattern

## 📁 Project Structure

```
fateh-tuition/
├── config/             # Configuration files
├── controllers/        # Controller classes
├── core/              # Core classes (Database, Auth, Controller, Model)
├── database/          # SQL schema
├── models/            # Model classes
├── public/            # Public assets (CSS, JS, uploads)
├── views/             # View templates
├── index.php          # Entry point
├── .htaccess          # Apache configuration
└── README.md
```

## 🚀 Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache web server with mod_rewrite enabled
- XAMPP/WAMP/MAMP or similar local development environment

### Setup Steps

1. **Clone or copy the project** to your web server directory:
   ```bash
   # For XAMPP
   cp -r fateh-tuition /xampp/htdocs/
   
   # For WAMP
   cp -r fateh-tuition /wamp64/www/
   ```

2. **Create the database:**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the `database/init.sql` file
   - Or run manually:
     ```sql
     source /path/to/fateh-tuition/database/init.sql
     ```

3. **Configure database connection:**
   - Edit `config/database.php`
   - Update credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'fateh_tuition');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

4. **Configure application URL:**
   - Edit `config/constants.php`
   - Update the APP_URL:
     ```php
     define('APP_URL', 'http://localhost/fateh-tuition');
     ```

5. **Access the application:**
   - Open browser and go to: `http://localhost/fateh-tuition`

## 👤 Default Login Credentials

### Admin Account (Pre-created)
- **Email:** admin@fatehtuition.com
- **Password:** password

> Note: Tutors and Students can register through the registration page.

## 📋 User Roles

| Role | Registration | Capabilities |
|------|--------------|--------------|
| Admin | Pre-created in DB | Full system access |
| Tutor | Self-register | Manage assigned classes, attendance, materials |
| Student | Self-register | View enrolled classes, attendance, payments |

## 🔒 Security Features

- Password hashing with bcrypt
- CSRF protection on all forms
- SQL injection prevention with PDO prepared statements
- XSS protection with output escaping
- Session timeout (30 minutes)
- Protected directories via .htaccess

## 📝 Module URLs

| Module | URL |
|--------|-----|
| Home | `/index.php` |
| Login | `/index.php?page=login` |
| Register | `/index.php?page=register` |
| Admin Dashboard | `/index.php?page=admin` |
| Tutor Dashboard | `/index.php?page=tutor` |
| Student Dashboard | `/index.php?page=student` |

## 🎨 UI Components

- Bootstrap 5.3 framework
- Bootstrap Icons
- Responsive sidebar navigation
- Dashboard with stat cards
- Data tables with search/filter
- Form validation
- Flash messages
- Modal dialogs

## 📊 Reports Available

1. **Attendance Report** - By class, date range
2. **Payment Report** - Monthly, by status
3. **Student List** - By class, status

## 🔧 Configuration Options

### Session Timeout
```php
// config/constants.php
define('SESSION_TIMEOUT', 30 * 60); // 30 minutes
```

### File Upload Settings
```php
// config/constants.php
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'jpg', 'jpeg', 'png']);
```

### Pagination
```php
// config/constants.php
define('ITEMS_PER_PAGE', 10);
```

## 🐛 Troubleshooting

### Database Connection Error
- Check MySQL service is running
- Verify credentials in `config/database.php`
- Ensure database exists

### 403 Forbidden Error
- Check .htaccess file permissions
- Ensure mod_rewrite is enabled
- Check directory permissions

### Session Issues
- Verify PHP session directory is writable
- Check session configuration in php.ini

## 📄 License

This project is created for educational purposes.

## 👨‍💻 Development

Created for Fateh Tuition Center Management System project.

---

**Version:** 1.0.0  
**Last Updated:** January 2026
