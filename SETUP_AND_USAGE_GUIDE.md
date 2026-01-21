# CodeIgniter Registration & Login System - Setup Guide

## Project Overview
This is a complete CodeIgniter application with user registration, login, and dealer management system. It includes:
- User Registration (Employee/Dealer)
- User Login with email and password
- Dealer Profile Management
- Employee dashboard to view and filter dealers
- Complete form validation (Client-side & Server-side)
- AJAX-based form submission
- Secure password hashing with BCRYPT
- Server-side pagination

---

## Prerequisites
- XAMPP (with Apache & MySQL)
- PHP 5.6+
- CodeIgniter Framework (already set up)
- Modern web browser

---

## Step 1: Setup Database

### 1.1 Create Database using MySQL Workbench or phpMyAdmin

1. **Open phpMyAdmin:**
   - Go to `http://localhost/phpmyadmin`
   
2. **Run SQL Script:**
   - In phpMyAdmin, go to "Import" tab
   - Upload the `database_setup.sql` file from the project root
   - Or copy the SQL content and execute it directly

**Alternatively, use MySQL Command Line:**
```bash
mysql -u root -p < c:\xampp\htdocs\cicrud\database_setup.sql
```

**Or execute directly in MySQL:**
```sql
-- Create Database
CREATE DATABASE IF NOT EXISTS ci_assignment;
USE ci_assignment;

-- Users Table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('Employee', 'Dealer') NOT NULL,
    is_profile_completed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Dealer Profile Table
CREATE TABLE dealer_profiles (
    profile_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    city VARCHAR(50) NOT NULL,
    state VARCHAR(50) NOT NULL,
    zip_code VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Create indexes
CREATE INDEX idx_email ON users(email);
CREATE INDEX idx_user_type ON users(user_type);
CREATE INDEX idx_zip_code ON dealer_profiles(zip_code);
```

---

## Step 2: Verify CodeIgniter Configuration

### 2.1 Check Database Configuration
File: `c:\xampp\htdocs\cicrud\application\config\database.php`

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',  // Your MySQL password if any
    'database' => 'ci_assignment',
    'dbdriver' => 'mysqli',
);
```

### 2.2 Check Base Configuration
File: `c:\xampp\htdocs\cicrud\application\config\config.php`

Make sure `$config['base_url']` is set correctly:
```php
$config['base_url'] = 'http://localhost/cicrud/';
```

---

## Step 3: Application Structure

```
cicrud/
├── application/
│   ├── config/
│   │   ├── database.php (Updated)
│   │   └── routes.php (Updated)
│   ├── controllers/
│   │   ├── Auth.php (NEW - Registration & Login)
│   │   ├── Dashboard.php (NEW - User Dashboard)
│   │   └── Dealer.php (NEW - Dealer Management)
│   ├── models/
│   │   ├── User_model.php (Updated)
│   │   └── Dealer_model.php (NEW)
│   └── views/
│       ├── register.html (NEW)
│       ├── login.html (NEW)
│       ├── dashboard.html (NEW)
│       ├── complete_profile.html (NEW)
│       ├── edit_profile.html (NEW)
│       └── dealer_list.html (NEW)
└── database_setup.sql (NEW - Database schema)
```

---

## Step 4: How to Use the Application

### 4.1 Access the Application
1. **Start XAMPP:**
   - Start Apache and MySQL services
   
2. **Open Browser:**
   - Go to `http://localhost/cicrud/`
   - You'll be redirected to the login page

### 4.2 User Registration

**URL:** `http://localhost/cicrud/auth/register`

**Steps:**
1. Click "Register here" from login page or go directly to registration
2. Fill in the following fields:
   - First Name (Min 2 characters)
   - Last Name (Min 2 characters)
   - Email (Valid email format, must not exist)
   - Password (Min 6 characters)
   - User Type (Employee or Dealer)
3. Email validation happens in real-time via AJAX
4. Click "Register"
5. On success, redirected to login page

**Validation:**
- All fields are required
- Email must be in valid format (user@domain.com)
- Email must not already exist in database
- Password minimum 6 characters
- First/Last Name minimum 2 characters

### 4.3 User Login

**URL:** `http://localhost/cicrud/auth/login`

**Steps:**
1. Enter email and password
2. Click "Login"
3. On success:
   - **Employees** → Directed to dashboard
   - **Dealers** → Directed to complete profile (first login only)

**Validation:**
- Both fields required
- Email must be in valid format
- Email and password must match

### 4.4 Dealer Profile Completion (First Login)

**URL:** `http://localhost/cicrud/dealer/complete_profile`

**Steps:**
1. Fill in location details:
   - City (Min 2 characters)
   - State (Min 2 characters)
   - Zip Code (Exactly 5 digits)
2. Click "Complete Profile"
3. Profile saved, redirected to dashboard

**Note:** This page appears only for Dealers on their first login.

### 4.5 Employee Dashboard

**URL:** `http://localhost/cicrud/dashboard`

**Features:**
- Welcome message with user information
- "View Dealers" button to see all dealers with filtering options

### 4.6 View Dealers (Employees Only)

**URL:** `http://localhost/cicrud/dealer/list_dealers`

**Features:**
- Display list of all dealers with details
- Filter by Zip Code dropdown
- Server-side pagination (10 dealers per page)
- Shows: First Name, Last Name, Email, City, State, Zip Code

### 4.7 Dealer Profile Management

**URL:** `http://localhost/cicrud/dealer/edit_profile`

**Features:**
- View and edit dealer information
- Edit City, State, Zip Code
- Display First Name, Last Name, Email (read-only)
- Update profile information

---

## Step 5: Testing the Application

### Test Case 1: Registration Flow
1. Register as Employee
   - First Name: John
   - Last Name: Doe
   - Email: john@example.com
   - Password: password123
   - User Type: Employee
   
2. Register as Dealer
   - First Name: Jane
   - Last Name: Smith
   - Email: jane@example.com
   - Password: password123
   - User Type: Dealer
   - City: New York
   - State: NY
   - Zip: 10001

### Test Case 2: Email Validation
1. Try to register with invalid email
   - Should show error message
   
2. Try to register with existing email
   - AJAX check should show "Email already registered"

### Test Case 3: Login & Dealer Profile
1. Login as dealer (Jane)
2. Should be redirected to complete profile page
3. Fill in city, state, zip
4. Should redirect to dashboard

### Test Case 4: Employee Features
1. Login as Employee (John)
2. Click "View Dealers"
3. Should see Jane's dealer profile
4. Filter by zip code (10001)
5. Should show Jane's details

### Test Case 5: Dealer Edit Profile
1. Login as Dealer
2. Go to Dashboard → Edit Profile
3. Update city, state, zip
4. Should show success message

---

## Important Features Implemented

✅ **Registration Module:**
- Five registration fields (First Name, Last Name, Email, Password, User Type)
- Real-time email validation via AJAX
- Email format validation (rejects incomplete emails)
- AJAX form submission
- Server-side form validation
- Success/Fail alerts

✅ **Login Module:**
- Email and Password validation
- Secure password hashing (BCRYPT)
- AJAX form submission
- Conditional redirect based on user type
- Session management

✅ **Dealer Profile Management:**
- First login profile completion for dealers
- City, State, Zip Code fields
- Edit profile functionality
- Server-side validation

✅ **Employee Features:**
- View list of all dealers
- Filter/Search by Zip Code
- Server-side pagination (10 per page)

✅ **Security Features:**
- Secure password hashing using BCRYPT
- Form validation on both client and server
- AJAX request validation
- Session-based authentication
- SQL injection prevention (Query Builder)

✅ **User Experience:**
- Bootstrap 5 responsive UI
- Gradient backgrounds and smooth animations
- Error messages and validation feedback
- Loading states and success alerts
- Mobile-responsive design

---

## File Structure & Key Files

### Controllers
- **Auth.php** - Registration, Login, Email validation
- **Dashboard.php** - User dashboard
- **Dealer.php** - Dealer profile and list management

### Models
- **User_model.php** - User authentication and queries
- **Dealer_model.php** - Dealer profile queries

### Views (HTML)
- **register.html** - Registration form
- **login.html** - Login form
- **dashboard.html** - User dashboard
- **complete_profile.html** - Dealer profile completion
- **edit_profile.html** - Dealer profile editor
- **dealer_list.html** - Dealer list with pagination

### Database
- **database_setup.sql** - Database schema and tables

---

## Troubleshooting

### Issue: "404 Page Not Found"
**Solution:** 
- Check if `.htaccess` file exists in project root
- Enable mod_rewrite in Apache
- Verify base_url in config.php

### Issue: "Cannot connect to database"
**Solution:**
- Check if MySQL is running
- Verify database credentials in database.php
- Ensure 'ci_assignment' database exists
- Run database_setup.sql script

### Issue: "Class not found" errors
**Solution:**
- Check controller/model file names match class names (Case-sensitive in Linux)
- Verify models are loaded in controller constructors
- Check autoload.php for required libraries

### Issue: Email validation not working
**Solution:**
- Ensure jQuery is loaded
- Check browser console for errors
- Verify AJAX requests are sent to correct URL
- Check X-Requested-With header is set

### Issue: Session not persisting
**Solution:**
- Check if session library is autoloaded
- Verify database session table exists (or use file-based sessions)
- Check browser cookie settings

---

## Deployment Checklist

Before going to production:
- [ ] Change database password
- [ ] Set $config['base_url'] correctly
- [ ] Set $config['db_debug'] = FALSE
- [ ] Set proper file permissions
- [ ] Enable HTTPS
- [ ] Update password hashing algorithm if needed
- [ ] Implement CSRF protection tokens
- [ ] Set up proper error logging
- [ ] Backup database regularly

---

## Support & Debugging

### Enable Error Logging:
File: `application/config/config.php`
```php
$config['log_threshold'] = 1; // Log errors
```

### View Logs:
Check `application/logs/` directory for error messages

---

## Notes
- All passwords are hashed using PHP's password_hash() with BCRYPT algorithm
- Emails are unique in the database
- Sessions are stored in database (adjust in config if needed)
- Pagination is server-side with 10 records per page
- All HTML views use .html extension with embedded JavaScript
- Forms use AJAX for submission

---

**Created:** January 2026
**CodeIgniter Version:** 3.x
**PHP Requirement:** 5.6+
