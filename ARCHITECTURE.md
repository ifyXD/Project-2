# 🥔 Potato Kitchen - Architecture Overview

## User Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                     HOME PAGE (/)                               │
│         (Welcome screen with Register/Login buttons)            │
└─────────────────┬───────────────────────────────────────────────┘
                  │
        ┌─────────┴─────────┐
        │                   │
        ▼                   ▼
    REGISTER             LOGIN
    (/register)         (/login)
        │                   │
        │                   │
   ┌────▼──────────┐  ┌──────▼─────────┐
   │ Registration  │  │  Login Form    │
   │    Form       │  │  (Email/Pwd)   │
   └────┬──────────┘  └──────┬─────────┘
        │                     │
        │ POST /register      │ POST /login
        │ (validation)        │ (authentication)
        │                     │
   ┌────▼──────────┐  ┌──────▼─────────┐
   │  Store User   │  │ Check Creds    │
   │  in Database  │  │ in Database    │
   └────┬──────────┘  └──────┬─────────┘
        │                     │
        │                     ├─► Valid ───┐
        │                     │            │
        │               Invalid │            │
        │                     └─► Show     │
        │                        Error    │
        │                                  │
        └─────────────────┬────────────────┘
                          │
                          ▼
                   ┌──────────────┐
                   │  DASHBOARD   │
                   │ (/dashboard) │
                   │ [Protected]  │
                   └──────┬───────┘
                          │
                          │ Authenticated User
                          │
                   ┌──────▼───────┐
                   │  POST /logout│
                   │  (Session    │
                   │   cleanup)   │
                   └──────┬───────┘
                          │
                          ▼
                   ┌──────────────┐
                   │  HOME PAGE   │
                   │   (Logged    │
                   │    Out)      │
                   └──────────────┘
```

## Component Structure

```
app/Http/Controllers/
├── RegisterController
│   ├── create()     → Show registration form
│   └── store()      → Process & save registration
│
└── LoginController
    ├── create()     → Show login form
    ├── store()      → Authenticate & start session
    └── destroy()    → End session & logout

app/Http/Requests/
├── RegisterRequest  → Validate registration data
└── LoginRequest     → Validate login data

resources/views/
├── layouts/
│   └── app.blade.php        → Master layout (nav, errors, etc)
├── auth/
│   ├── register.blade.php   → Registration form
│   └── login.blade.php      → Login form
├── welcome.blade.php        → Home page
└── dashboard.blade.php      → Protected user dashboard
```

## Database Schema

```
┌─────────────────────────────────────────┐
│          users (table)                  │
├─────────────────────────────────────────┤
│ id (PK)                                 │
│ name (string)                           │
│ email (string, UNIQUE)                  │
│ email_verified_at (timestamp, nullable) │
│ password (string, hashed)               │
│ remember_token (string, nullable)       │
│ created_at (timestamp)                  │
│ updated_at (timestamp)                  │
└─────────────────────────────────────────┘
```

## Routes Map

```
PUBLIC ROUTES (No authentication required)
├── GET  /                    → Home page (welcome.blade.php)
├── GET  /register            → Show registration form
├── POST /register            → Process registration
├── GET  /login               → Show login form
└── POST /login               → Process login

PROTECTED ROUTES (Authentication required)
├── GET  /dashboard           → User dashboard
└── POST /logout              → User logout

MIDDLEWARE
└── auth               → Protects dashboard and logout routes
```

## Validation Rules

### Registration
```
name
  - required
  - string
  - max 255 characters

email
  - required
  - valid email format
  - max 255 characters
  - unique in users table

password
  - required
  - minimum 8 characters
  - must be confirmed (matches password_confirmation field)
```

### Login
```
email
  - required
  - valid email format

password
  - required
```

## Security Features

```
┌─────────────────────────────────────────────┐
│          SECURITY LAYERS                    │
├─────────────────────────────────────────────┤
│ 1. CSRF Protection                          │
│    ↳ Token in all POST forms               │
│                                             │
│ 2. Password Hashing                         │
│    ↳ bcrypt algorithm                       │
│    ↳ Automatic in User model                │
│                                             │
│ 3. Session Management                       │
│    ↳ Token regeneration on login            │
│    ↳ Token invalidation on logout           │
│                                             │
│ 4. Input Validation                         │
│    ↳ Form requests (RegisterRequest,        │
│      LoginRequest)                          │
│    ↳ Database constraints                   │
│                                             │
│ 5. SQL Injection Prevention                 │
│    ↳ Eloquent ORM parameter binding         │
│                                             │
│ 6. Protected Routes                         │
│    ↳ auth middleware on /dashboard          │
│    ↳ Automatic redirect to login            │
└─────────────────────────────────────────────┘
```

## Test Coverage

```
Tests\Feature\AuthenticationTest
├── test_registration_page_is_accessible()
├── test_login_page_is_accessible()
├── test_user_can_register()
├── test_registration_requires_valid_email()
├── test_registration_requires_password_confirmation()
├── test_registration_requires_minimum_password_length()
├── test_registration_requires_unique_email()
├── test_user_can_login()
├── test_login_fails_with_invalid_credentials()
├── test_dashboard_is_protected()
├── test_authenticated_user_can_access_dashboard()
└── test_user_can_logout()

Result: 12/12 PASSED ✅
```

## File Dependencies

```
routes/web.php
  ├── RegisterController
  │   └── App/Models/User
  │       └── Database: users table
  │
  ├── LoginController
  │   └── Auth facade
  │       └── Database: users table
  │
  └── Blade templates
      ├── resources/views/auth/register.blade.php
      ├── resources/views/auth/login.blade.php
      ├── resources/views/dashboard.blade.php
      ├── resources/views/welcome.blade.php
      └── resources/views/layouts/app.blade.php
          └── Tailwind CSS (resources/css/app.css)
```

## Workflow Summary

### Registration Workflow
```
1. User clicks "Sign Up"
   ↓
2. GET /register → RegisterController@create
   ↓
3. Display registration form (register.blade.php)
   ↓
4. User fills form and submits
   ↓
5. POST /register → RegisterController@store
   ↓
6. Validate using RegisterRequest
   ↓
7. Hash password and save user to database
   ↓
8. Redirect to login with success message
```

### Login Workflow
```
1. User clicks "Login"
   ↓
2. GET /login → LoginController@create
   ↓
3. Display login form (login.blade.php)
   ↓
4. User enters credentials and submits
   ↓
5. POST /login → LoginController@store
   ↓
6. Validate using LoginRequest
   ↓
7. Attempt authentication with provided credentials
   ↓
8a. Success: Regenerate session, redirect to dashboard
   ↓
8b. Failure: Show error, stay on login page
```

### Logout Workflow
```
1. User clicks "Logout"
   ↓
2. POST /logout → LoginController@destroy
   ↓
3. Logout user from session
   ↓
4. Invalidate session
   ↓
5. Regenerate session token
   ↓
6. Redirect to home page
```

---

This architecture provides a secure, scalable foundation for user authentication in your Potato Kitchen website! 🥔✨
