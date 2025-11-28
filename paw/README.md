# Student Attendance Management System - Setup Guide

## Project Overview
Web-based attendance management system for Algiers University with role-based access for professors, students, and administrators.

## Technologies Used
- **Frontend:** HTML, CSS, jQuery
- **Backend:** PHP 
- **Database:** MariaDB/MySQL

## Installation Steps

### 1. Database Setup

1. Start your MySQL/MariaDB server (XAMPP, WAMP, or MAMP)

2. Create the database and tables:
```bash
mysql -u root -p < database/schema.sql
```

3. Load seed data (test users and sample data):
```bash
mysql -u root -p attendance_system < database/seed.sql
```

Alternatively, you can use phpMyAdmin:
- Open phpMyAdmin
- Create new database called `attendance_system`
- Import `database/schema.sql`
- Import `database/seed.sql`

### 2. Backend Configuration

1. Update database credentials in `backend/config/constants.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'attendance_system');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
```

2. Create uploads directory:
```bash
mkdir -p backend/uploads/justifications
mkdir -p backend/logs
```

Set permissions (Linux/Mac):
```bash
chmod 755 backend/uploads
chmod 755 backend/logs
```

### 3. Running the Application

1. Place the project in your web server directory:
   - **XAMPP:** `C:\xampp\htdocs\paw\`
   - **WAMP:** `C:\wamp64\www\paw\`
   - **MAMP:** `/Applications/MAMP/htdocs/paw/`

2. Start your web server (Apache)

3. Open your browser and navigate to:
```
http://localhost/paw/frontend/index.html
```

## Test Accounts

### Administrator
- **Username:** admin
- **Password:** password123

### Professor
- **Username:** prof_benali
- **Password:** password123

### Student
- **Username:** student_001
- **Password:** password123

## Project Structure

```
paw/
├── database/
│   ├── schema.sql          # Database structure
│   └── seed.sql            # Sample data
├── backend/
│   ├── config/
│   │   ├── constants.php   # App settings
│   │   └── database.php    # DB connection
│   ├── classes/
│   │   ├── User.php
│   │   ├── Student.php
│   │   ├── Course.php
│   │   ├── Session.php
│   │   ├── Attendance.php
│   │   └── Justification.php
│   ├── utils/
│   │   ├── Validator.php
│   │   ├── FileUploader.php
│   │   └── Logger.php
│   ├── api/
│   │   ├── auth.php
│   │   ├── courses.php
│   │   ├── attendance.php
│   │   ├── students.php
│   │   ├── justifications.php
│   │   └── reports.php
│   └── uploads/
└── frontend/
    ├── index.html          # Login page
    ├── professor/
    │   ├── home.html
    │   ├── session.html
    │   └── summary.html
    ├── student/
    │   ├── home.html
    │   └── attendance.html
    ├── admin/
    │   ├── home.html
    │   ├── statistics.html
    │   └── students.html
    └── assets/
        ├── css/
        │   └── main.css
        └── js/
            ├── utils.js
            ├── auth.js
            ├── professor.js
            ├── student.js
            └── admin.js
```

## Features

### Professor Features
- Create attendance sessions
- Mark students as Present/Absent/Late/Excused
- View attendance reports and statistics
- Review justification requests
- Export attendance data

### Student Features
- View enrolled courses
- Check attendance status
- Submit absence justifications with file upload
- View justification approval status
- Download attendance summary

### Administrator Features
- View system statistics and analytics
- Manage student accounts
- Import students from Excel (CSV)
- Export student lists
- Interactive charts and reports

## Development Status

✅ **Completed:**
- Database schema with all tables
- Backend API endpoints (auth, courses, attendance, students, justifications, reports)
- Core PHP classes (User, Student, Course, Session, Attendance, Justification)
- Utility classes (Validator, FileUploader, Logger)
- Login page with authentication
- Professor home page
- CSS styling (mobile-first responsive)
- JavaScript utilities and authentication

⚠️ **To Complete (Follow project_plan.md):**
- Professor session management page (session.html)
- Professor attendance summary page (summary.html)
- Student pages (home.html, attendance.html)
- Admin pages (home.html, statistics.html, students.html)
- Chart.js integration for statistics
- Additional JavaScript files (student.js, admin.js)

## Next Steps

1. **Test the login** - Visit http://localhost/paw/frontend/index.html
2. **Create remaining pages** - Follow the detailed plan in `project_plan.md`
3. **Test all features** - Use the test accounts to verify each role
4. **Prepare for demo** - Practice common scenarios

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in `backend/config/constants.php`
- Ensure database `attendance_system` exists

### 404 Errors on API Calls
- Check that files are in the correct directory
- Verify Apache is running
- Check file permissions

### Login Not Working
- Check browser console for errors
- Verify jQuery is loading
- Check that session is enabled in php.ini

### File Upload Issues
- Ensure `backend/uploads/justifications/` directory exists
- Check directory permissions (755 or 777)
- Verify `upload_max_filesize` in php.ini

## Security Notes

- All passwords are hashed using PHP's `password_hash()`
- SQL injection prevented via prepared statements
- XSS protection via input sanitization
- CSRF tokens should be added for production
- File uploads validated by type and size

## Performance Tips

- Database indexes already created on foreign keys
- Use pagination for large data sets
- Enable caching for production
- Optimize images and minify CSS/JS

## Support & Documentation

- Full project plan: `project_plan.md`
- API documentation: See comments in `backend/api/*.php`
- Database schema: `database/schema.sql`

## Evaluation Preparation

Before the demo on November 29:
1. ✅ Verify all test accounts work
2. ⏳ Complete all required pages (8 minimum)
3. ⏳ Test all CRUD operations
4. ⏳ Prepare to explain:
   - Database design decisions
   - Security measures implemented
   - How attendance workflow works
   - Excel import/export process

## License

Academic project for Algiers University - Advanced Web Programming Course

---

**Good luck with your project! Follow the detailed implementation plan in `project_plan.md` to complete all remaining features.**
