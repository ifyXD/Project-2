# Getting Started - Quick Start Guide

## 🚀 Starting Your Application

### Prerequisites
- PHP 8.2 or higher (you have it)
- MySQL running (via XAMPP)
- Composer installed
- Node.js and npm installed

### Step 1: Ensure MySQL is Running
Make sure your XAMPP MySQL server is running. You can verify this by checking if the database exists:

```bash
"C:\xampp\mysql\bin\mysql.exe" -u root -e "SHOW DATABASES;"
```

You should see `potato_kitchen_website` in the list.

### Step 2: Start Laravel Development Server
Open a terminal in your project directory and run:

```bash
php artisan serve
```

You should see:
```
INFO  Server running on [http://127.0.0.1:8000].
```

### Step 3: Visit the Application
Open your browser and go to: **http://localhost:8000**

You should see the Potato Kitchen welcome page with two buttons:
- 📝 Sign Up
- 🔐 Login

## 📝 Testing Registration

1. Click the **"Sign Up"** button
2. Fill in the registration form:
   - **Full Name**: John Doe
   - **Email**: john@example.com
   - **Password**: password123
   - **Confirm Password**: password123
3. Click **"Register"**
4. You'll be redirected to the login page with a success message

## 🔐 Testing Login

1. Click the **"Login"** button (or you're already on it from registration)
2. Fill in the login form:
   - **Email**: john@example.com
   - **Password**: password123
3. Click **"Login"**
4. You'll be taken to your **Dashboard**

### Dashboard Features
On the dashboard, you'll see:
- Welcome message with your name
- Your email address
- Account creation date
- Current status (Active)
- A special welcome message from Potato Kitchen

## 🚪 Testing Logout

1. On the dashboard or any page, look at the top-right corner
2. Click the **"Logout"** button
3. You'll be redirected to the home page

## 🧪 Running Tests

To verify everything is working correctly, run the authentication tests:

```bash
php artisan test tests/Feature/AuthenticationTest.php
```

You should see 12 tests pass:
- ✅ Registration and validation tests
- ✅ Login and authentication tests
- ✅ Protected route tests
- ✅ Logout tests

## 📚 Testing Invalid Cases

### Test Registration Validation

**Invalid Email:**
1. Go to registration page
2. Try to register with email like "notanemail"
3. You should see: "The email field must be a valid email address"

**Password Too Short:**
1. Try to register with password "12345"
2. You should see: "The password field must be at least 8 characters"

**Passwords Don't Match:**
1. Try to register with password "password123" and confirmation "password456"
2. You should see: "The password field confirmation does not match"

**Duplicate Email:**
1. Register with an email
2. Try to register again with the same email
3. You should see: "The email has already been taken"

### Test Login Validation

**Wrong Password:**
1. Register an account
2. Try to login with the wrong password
3. You should see: "The provided credentials do not match our records"

**Non-existent Email:**
1. Try to login with an email that doesn't exist
2. You should see: "The provided credentials do not match our records"

## 🔒 Testing Protected Routes

**Try to Access Dashboard Without Login:**
1. If you're logged out, try to visit http://localhost:8000/dashboard
2. You should be redirected to the login page

**Access Dashboard While Logged In:**
1. Register and login
2. Visit http://localhost:8000/dashboard
3. You should see your dashboard

## 🛠️ Troubleshooting

### "Unknown database 'potato_kitchen_website'"
The database wasn't created properly. Run:
```bash
"C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS potato_kitchen_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
```

### "Unable to locate file in Vite manifest"
The assets haven't been built. Run:
```bash
npm run build
```

For development with live reload:
```bash
npm run dev
```

### Database Connection Error
Make sure:
1. XAMPP MySQL is running
2. `.env` file has correct database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=potato_kitchen_website
   DB_USERNAME=root
   DB_PASSWORD=
   ```

## 📱 Navigation

The navigation bar shows different options based on login status:

**When Logged Out:**
- 🥔 Potato Kitchen (home)
- Login
- Register

**When Logged In:**
- 🥔 Potato Kitchen (home)
- Welcome, [Your Name]
- Dashboard
- Logout

## 🎨 Customizing

### Change the Site Name
Edit `.env`:
```
APP_NAME="Your Kitchen Name"
```

### Change the Theme Colors
Edit the Blade templates and change:
- `bg-amber-600` → `bg-blue-600` (for blue theme)
- `text-amber-600` → `text-green-600` (for green theme)

### Add More Functionality
Check the `AUTHENTICATION_SETUP.md` file for ideas on what to add next!

## 📞 Support

If you have issues:
1. Check that MySQL is running
2. Verify `.env` database credentials
3. Run `php artisan migrate --fresh` to reset the database
4. Run `npm run build` to rebuild assets
5. Run the tests to verify functionality

---

Happy coding! 🥔✨
