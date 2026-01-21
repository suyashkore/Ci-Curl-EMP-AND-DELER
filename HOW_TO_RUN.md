# HOW TO RUN THE COMPLETE CODE

## 🎯 Complete Step-by-Step Instructions

Follow these exact steps to get your CodeIgniter application running:

---

## PART 1: DATABASE SETUP (2-3 minutes)

### Option A: Using phpMyAdmin (Easiest)

1. **Start XAMPP Services:**
   - Open XAMPP Control Panel
   - Click "Start" next to Apache
   - Click "Start" next to MySQL
   - Wait for both to show green checkmarks

2. **Open phpMyAdmin:**
   - Open your browser
   - Go to: `http://localhost/phpmyadmin`
   - Login with default credentials (no password usually)

3. **Import Database:**
   - Left side: Look for "New" button or Click "+" icon
   - Or go directly to: `http://localhost/phpmyadmin/?route=/database/create`
   - Create new database named: `ci_assignment`
   - Once created, select the database
   - Click "Import" tab at the top
   - Click "Choose File"
   - Select: `c:\xampp\htdocs\cicrud\database_setup.sql`
   - Click "Import" button
   - You'll see "Import successful" message
   - ✅ Database is ready!

### Option B: Using MySQL Command Line

1. **Open Command Prompt (Admin):**
   - Windows: Press Windows key, type "cmd", right-click "Command Prompt", select "Run as administrator"

2. **Navigate to MySQL:**
   ```cmd
   cd C:\xampp\mysql\bin
   ```

3. **Run the SQL file:**
   ```cmd
   mysql -u root -p < "C:\xampp\htdocs\cicrud\database_setup.sql"
   ```
   - If asked for password, just press Enter (no password by default)
   - You'll see successful messages

4. **Verify database creation:**
   ```cmd
   mysql -u root -p
   SHOW DATABASES;
   ```
   - You should see `ci_assignment` in the list
   - Type `exit` to quit

---

## PART 2: START SERVICES (1 minute)

### Start XAMPP Services:

1. **Open XAMPP Control Panel**
   - Windows: `C:\xampp\xampp-control.exe`
   - Or search "xampp" in Start menu

2. **Start Apache:**
   - Find "Apache" in the list
   - Click "Start" button
   - Status should turn green (running)

3. **Start MySQL:**
   - Find "MySQL" in the list
   - Click "Start" button
   - Status should turn green (running)

4. **Keep it running:**
   - Don't close the XAMPP window
   - Minimize it if needed

---

## PART 3: ACCESS THE APPLICATION (1 minute)

### Open the App:

1. **Open Web Browser**
   - Chrome, Firefox, Edge, Safari, etc.

2. **Go to Login Page:**
   - In address bar type: `http://localhost/cicrud/`
   - Press Enter
   - You should see the Login page

3. **If you see Login page = Setup successful! ✅**

---

## PART 4: TEST THE APPLICATION (5-10 minutes)

### TEST 1: Register as Employee

1. **Go to Registration:**
   - On login page, click "Register here" link
   - Or direct URL: `http://localhost/cicrud/auth/register`

2. **Fill Registration Form:**
   ```
   First Name:  John
   Last Name:   Doe
   Email:       john@example.com
   Password:    password123
   User Type:   Employee (select from dropdown)
   ```

3. **Test Email Validation:**
   - After entering email, wait 1 second
   - You should see: "Email available" in green
   - Try with another email: `john@example.com` (same email)
   - You should see: "Email already registered" in red

4. **Submit Form:**
   - Click "Register" button
   - Success message should appear
   - Automatically redirects to login page

5. **Success! ✅**

---

### TEST 2: Register as Dealer

1. **Go to Registration:**
   - Click "Register here" on login page

2. **Fill Form:**
   ```
   First Name:  Jane
   Last Name:   Smith
   Email:       jane@example.com
   Password:    password456
   User Type:   Dealer
   ```

3. **Submit:**
   - Click "Register"
   - See success message
   - Redirected to login

4. **Success! ✅**

---

### TEST 3: Login as Employee

1. **Go to Login Page:**
   - URL: `http://localhost/cicrud/auth/login`

2. **Enter Credentials:**
   ```
   Email:    john@example.com
   Password: password123
   ```

3. **Click Login:**
   - Success message appears
   - Redirected to Dashboard

4. **You're in Dashboard! ✅**

---

### TEST 4: Login as Dealer (First Time)

1. **Go to Login Page:**
   - URL: `http://localhost/cicrud/auth/login`

2. **Enter Dealer Credentials:**
   ```
   Email:    jane@example.com
   Password: password456
   ```

3. **Click Login:**
   - Special redirect to "Complete Your Profile"
   - You see form for City, State, Zip Code

4. **Fill Profile:**
   ```
   City:     New York
   State:    NY
   Zip Code: 10001
   ```

5. **Click "Complete Profile":**
   - Success message
   - Redirected to Dashboard

6. **Success! ✅**

---

### TEST 5: Employee Views Dealers

1. **Login as Employee (John):**
   - Email: `john@example.com`
   - Password: `password123`

2. **On Dashboard:**
   - Click "View Dealers" button
   - OR go to: `http://localhost/cicrud/dealer/list_dealers`

3. **See Dealer List:**
   - Jane Smith's information displayed
   - Columns: First Name, Last Name, Email, City, State, Zip Code

4. **Filter by Zip Code:**
   - Dropdown shows "10001" (Jane's zip)
   - Select it and click "Search"
   - Jane's record shows

5. **Success! ✅**

---

### TEST 6: Dealer Edits Profile

1. **Login as Dealer (Jane):**
   - Email: `jane@example.com`
   - Password: `password456`

2. **On Dashboard:**
   - Click "Edit Profile" button
   - OR go to: `http://localhost/cicrud/dealer/edit_profile`

3. **See Edit Form:**
   - First Name, Last Name, Email (read-only)
   - City, State, Zip Code (editable)
   - Current values pre-filled

4. **Update Information:**
   - Change City: `Los Angeles`
   - Change State: `CA`
   - Change Zip: `90001`
   - Click "Update Profile"

5. **See Success Message:**
   - "Profile updated successfully!"
   - Redirected to Dashboard

6. **Verify Update:**
   - Login as Employee
   - View Dealers
   - Jane's info now shows: Los Angeles, CA, 90001

7. **Success! ✅**

---

### TEST 7: Test Logout

1. **From Dashboard:**
   - Click "Logout" in top right
   - Redirected to login page

2. **Verify:**
   - Can't access dashboard without login
   - Try going to: `http://localhost/cicrud/dashboard`
   - Should redirect back to login

3. **Success! ✅**

---

## PART 5: TEST FORM VALIDATIONS

### Test Invalid Inputs:

1. **Registration - Empty Fields:**
   - Leave any field empty
   - Click Register
   - See error messages

2. **Registration - Short Names:**
   - First Name: `A` (only 1 character)
   - See error: "First name must be at least 2 characters"

3. **Registration - Invalid Email:**
   - Email: `notanemail`
   - See error: "Enter valid email address"

4. **Registration - Incomplete Email:**
   - Email: `user@gmail` (no .com)
   - See error: "Enter valid email address"

5. **Registration - Short Password:**
   - Password: `123` (less than 6)
   - See error: "Password must be at least 6 characters"

6. **Login - Invalid Email:**
   - Email: `wrong@example.com`
   - Password: `password123`
   - See error: "Invalid email or password"

7. **Complete Profile - Invalid Zip:**
   - Zip Code: `1234` (4 digits, needs 5)
   - See error: "Zip code must be exactly 5 digits"

8. **All validations working! ✅**

---

## PART 6: VERIFY DATABASE

### Check Data in Database:

1. **Open phpMyAdmin:**
   - Go to: `http://localhost/phpmyadmin`

2. **Check Users Table:**
   - Left sidebar: Select `ci_assignment` database
   - Click `users` table
   - You should see:
     - John Doe (Employee)
     - Jane Smith (Dealer)
   - Passwords are hashed (long encrypted strings)

3. **Check Dealer Profiles:**
   - Click `dealer_profiles` table
   - You should see Jane's profile:
     - City: Los Angeles
     - State: CA
     - Zip Code: 90001 (after update)

4. **Everything correct! ✅**

---

## COMMON ISSUES & SOLUTIONS

### Issue 1: "Cannot connect to database"
**Solution:**
- Check if MySQL is running (green in XAMPP)
- Go to phpMyAdmin: `http://localhost/phpmyadmin`
- If you can access phpMyAdmin, database is running
- Verify `database_setup.sql` was imported

### Issue 2: Page shows "404 Not Found"
**Solution:**
- Check if Apache is running (green in XAMPP)
- Make sure URL is correct: `http://localhost/cicrud/`
- Check `.htaccess` file exists in cicrud folder
- Enable mod_rewrite in Apache

### Issue 3: Email validation not working
**Solution:**
- Open browser Developer Tools (F12)
- Click Console tab
- Check for JavaScript errors
- Refresh page and try again
- Clear browser cache

### Issue 4: Database import failed
**Solution:**
- Try importing again
- Or use MySQL command line (Option B above)
- Verify file path: `c:\xampp\htdocs\cicrud\database_setup.sql`
- Check file is not corrupted

### Issue 5: Session lost after logout/reload
**Solution:**
- This is normal behavior
- Session is stored in server
- Reload page after redirect to ensure session started
- Check `application/config/config.php` has session settings

### Issue 6: Password not being hashed
**Solution:**
- Check PHP version is 5.5 or higher
- `password_hash()` was added in PHP 5.5
- Verify BCRYPT is available
- Check `User_model.php` is using `password_hash()`

---

## QUICK REFERENCE URLS

| Page | URL |
|------|-----|
| Login | `http://localhost/cicrud/auth/login` |
| Register | `http://localhost/cicrud/auth/register` |
| Dashboard | `http://localhost/cicrud/dashboard` |
| View Dealers | `http://localhost/cicrud/dealer/list_dealers` |
| Edit Profile | `http://localhost/cicrud/dealer/edit_profile` |
| Complete Profile | `http://localhost/cicrud/dealer/complete_profile` |

---

## TEST ACCOUNTS

After setup, use these to test:

**Employee Account:**
- Email: `john@example.com`
- Password: `password123`

**Dealer Account:**
- Email: `jane@example.com`
- Password: `password456`

---

## NEXT STEPS AFTER TESTING

1. **Explore Code:**
   - Open Controllers in `application/controllers/`
   - Open Models in `application/models/`
   - Open Views in `application/views/`

2. **Make Changes:**
   - Modify form fields
   - Add new validation rules
   - Change UI design
   - Add new features

3. **Learn More:**
   - Read `SETUP_AND_USAGE_GUIDE.md` for detailed documentation
   - Read `README_IMPLEMENTATION.md` for technical details
   - CodeIgniter Documentation: `https://codeigniter.com/user_guide/`

---

## FINAL CHECKLIST

- [ ] XAMPP installed and running
- [ ] Apache service started (green)
- [ ] MySQL service started (green)
- [ ] Database imported successfully
- [ ] Can access `http://localhost/cicrud/`
- [ ] Can register new user
- [ ] Can login with credentials
- [ ] Can view dealers (as employee)
- [ ] Can edit profile (as dealer)
- [ ] Can logout
- [ ] Database shows saved data

**If all checkboxes are ✅, you're done!**

---

## 🎉 SUCCESS!

Your CodeIgniter Registration & Login system is now fully functional and ready to use!

**Enjoy your assignment! Good luck with your studies! 📚**

---

*Questions? Check the documentation files or the code comments.*
