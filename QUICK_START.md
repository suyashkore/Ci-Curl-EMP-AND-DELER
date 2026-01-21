# QUICK START GUIDE - CodeIgniter Assignment

## ⚡ Quick Setup (5 Minutes)

### Step 1: Create Database (2 minutes)

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Go to "Import" tab
3. Upload file: `c:\xampp\htdocs\cicrud\database_setup.sql`
4. Click "Import"
5. Done! Database created with tables

**Alternatively:**
- Open MySQL Command Line
- Run: `mysql -u root -p < c:\xampp\htdocs\cicrud\database_setup.sql`

### Step 2: Verify Configuration (1 minute)

Check file: `c:\xampp\htdocs\cicrud\application\config\database.php`

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',        // Change if you set MySQL password
    'database' => 'ci_assignment',
    'dbdriver' => 'mysqli',
);
```

### Step 3: Start XAMPP (1 minute)

1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

### Step 4: Access Application (1 minute)

1. Open Browser
2. Go to: `http://localhost/cicrud/`
3. You'll be on the login page

---

## 📝 Test the Application

### Test Registration:
1. Click "Register here"
2. Fill details:
   - First Name: John
   - Last Name: Doe
   - Email: john@example.com
   - Password: password123
   - User Type: Employee
3. Click Register
4. On success, click Login

### Test Login:
1. Email: john@example.com
2. Password: password123
3. Click Login
4. See Dashboard

### Test Dealer Features:
1. Register another account:
   - First Name: Jane
   - Last Name: Smith
   - Email: jane@example.com
   - Password: password123
   - User Type: Dealer
2. Login with Jane's account
3. Fill dealer profile: City, State, Zip Code
4. See Dashboard

### Test Employee Features:
1. Login as John (Employee)
2. Click "View Dealers"
3. See Jane's dealer profile
4. Filter by Zip Code

---

## 📁 Project Files

### Controllers (Business Logic)
```
application/controllers/
├── Auth.php          - Login, Registration, Email Check
├── Dashboard.php     - User Dashboard
└── Dealer.php        - Dealer Management
```

### Models (Database)
```
application/models/
├── User_model.php    - User queries
└── Dealer_model.php  - Dealer queries
```

### Views (Frontend)
```
application/views/
├── register.html          - Registration form
├── login.html             - Login form
├── dashboard.html         - Dashboard
├── complete_profile.html  - Dealer profile (first login)
├── edit_profile.html      - Edit dealer info
└── dealer_list.html       - List of dealers
```

### Database
```
database_setup.sql        - Create tables
```

---

## 🔐 Features Implemented

✅ Registration (5 fields)
✅ Login (Email + Password)
✅ Email Validation (Real-time AJAX)
✅ Password Hashing (BCRYPT)
✅ Dealer Profile (City, State, Zip)
✅ View Dealers List
✅ Filter by Zip Code
✅ Edit Profile
✅ Server-side Pagination
✅ Form Validation (Client + Server)
✅ AJAX Form Submission
✅ Session Management
✅ Bootstrap Responsive UI
✅ Success/Fail Alerts

---

## 🚀 URLs

| URL | Purpose |
|-----|---------|
| http://localhost/cicrud/ | Auto-redirects to login |
| http://localhost/cicrud/auth/register | Registration |
| http://localhost/cicrud/auth/login | Login |
| http://localhost/cicrud/dashboard | Dashboard |
| http://localhost/cicrud/dealer/list_dealers | View Dealers |
| http://localhost/cicrud/dealer/edit_profile | Edit Profile |
| http://localhost/cicrud/auth/logout | Logout |

---

## 🆘 Troubleshooting

### Database Error?
- Check if MySQL is running
- Verify database credentials
- Run: `mysql -u root -p < database_setup.sql`

### Page Not Found?
- Check if Apache is running
- Verify base_url in config.php
- Check .htaccess file exists

### Email validation not working?
- Check browser console (F12) for errors
- Ensure jQuery is loaded
- Clear browser cache

---

## 📞 Default Test Accounts

After running database setup, you can register and test:

**Employee Account:**
- Email: employee@test.com
- Password: test123456
- User Type: Employee

**Dealer Account:**
- Email: dealer@test.com
- Password: test123456
- User Type: Dealer
- City: New York
- State: NY
- Zip: 10001

---

## ✨ Complete Features List

### Registration Module
- ✅ 5 fields: First Name, Last Name, Email, Password, User Type
- ✅ Real-time email validation (AJAX)
- ✅ Email format validation
- ✅ Duplicate email check
- ✅ Server-side validation
- ✅ Success/Error alerts

### Login Module
- ✅ Email & Password validation
- ✅ Secure BCRYPT password hashing
- ✅ User type detection
- ✅ Automatic redirection based on user type
- ✅ Session management

### Dealer Features
- ✅ Profile completion on first login
- ✅ Edit City, State, Zip Code
- ✅ Profile update functionality

### Employee Features
- ✅ View all dealers
- ✅ Filter dealers by Zip Code
- ✅ Server-side pagination (10 per page)
- ✅ Dealer information display

### Security
- ✅ BCRYPT password hashing
- ✅ AJAX request validation
- ✅ SQL injection prevention
- ✅ Session-based authentication

### UI/UX
- ✅ Bootstrap 5 responsive design
- ✅ Gradient backgrounds
- ✅ Smooth animations
- ✅ Mobile responsive
- ✅ Error message display
- ✅ Success alerts

---

**Everything is ready to use! Just import the database and start testing.**

For detailed information, see: `SETUP_AND_USAGE_GUIDE.md`
