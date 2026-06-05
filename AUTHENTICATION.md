# Authentication Setup Documentation

## Overview
Your TalentHub application now has complete authentication implemented with route protection using middleware.

## Test Credentials

Use these credentials to login and test the application:

```
Email: test@example.com
Password: password123
```

## What Was Implemented

### 1. **Authentication Controller** (`app/Http/Controllers/AuthController.php`)
   - `login()` - Shows login form
   - `authenticate()` - Processes login credentials
   - `register()` - Shows registration form
   - `store()` - Creates new user account
   - `logout()` - Logs out authenticated user
   - `forgotPassword()` - Shows forgot password form (placeholder)

### 2. **Route Protection**

#### Public Routes (Accessible to anyone)
- `/upwork` - Upwork page
- `/details` - Details page
- `/login` - Login page (redirects to dashboard if already logged in)
- `/register` - Registration page (redirects to dashboard if already logged in)
- `/forgot-password` - Forgot password page (redirects to dashboard if already logged in)

#### Protected Routes (Requires authentication)
- `/` - Home page
- `/dashboard` - Dashboard
- `/jobs` - Jobs listing
- `/jobs/create` - Create job page
- `/candidates` - Candidates page
- `/applications` - Applications page
- `/interviews` - Interviews page
- `/offers` - Offers page
- `/reports` - Reports page
- `/admin/enterprises/*` - Enterprise CRUD operations
- `/enterprises/*` - Enterprise CRUD operations (alternative routes)

### 3. **Middleware Configuration**

```php
// Guest middleware - redirects authenticated users to dashboard
Route::middleware('guest')->group(function () {
    Route::get('/login', ...);
    Route::post('/login', ...);
    Route::get('/register', ...);
    Route::post('/register', ...);
});

// Auth middleware - requires authentication
Route::middleware('auth')->group(function () {
    // All RMS routes
    // Enterprise CRUD routes
});
```

### 4. **Authentication Views**
- **Login Page** (`resources/views/RMS/login.blade.php`)
  - Email and password fields
  - Form validation with error alerts (SweetAlert2)
  - CSRF token protection
  - Link to registration and forgot password pages

- **Register Page** (`resources/views/RMS/register.blade.php`)
  - Name, email, password, and confirm password fields
  - Form validation with error alerts
  - Password confirmation matching
  - CSRF token protection
  - Link to login page

### 5. **Navigation Updates**
The layout now displays different navigation based on authentication status:

**For Authenticated Users:**
- Shows username in header
- Navigation links to Dashboard, Jobs, Candidates, etc.
- Logout button

**For Unauthenticated Users:**
- Shows login and register buttons
- Navigation links to public pages (Upwork, Details)

### 6. **User Model**
Already configured with:
- Name, email, password, role fields
- Password hashing using bcrypt
- Email verification support (optional)
- Role-based access support

## Workflow

### User Registration
1. User clicks "Create an account" on login page
2. Fills registration form with name, email, password
3. System validates inputs
4. Password is confirmed
5. User is created with hashed password and `role = 'user'`
6. User is automatically logged in
7. Redirected to dashboard

### User Login
1. User visits `/login`
2. Enters email and password
3. System validates credentials against database
4. If valid, session is created and user is logged in
5. Redirected to `/dashboard`
6. If invalid, error message displayed with SweetAlert2

### User Logout
1. User clicks logout button
2. Session is destroyed
3. User is redirected to login page
4. Success message displayed

### Route Protection
- Unauthenticated users trying to access protected routes are redirected to `/login`
- Authenticated users trying to access login/register pages are redirected to `/dashboard`
- All routes include CSRF protection

## Database

The `users` table contains:
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `role` - User role (admin, user, etc.)
- `remember_token` - For "Remember me" functionality
- `email_verified_at` - Optional email verification timestamp
- `created_at`, `updated_at` - Timestamps

## Security Features

✅ **CSRF Protection** - All forms include `@csrf` token  
✅ **Password Hashing** - Passwords stored as bcrypt hash  
✅ **Session Management** - Sessions stored in database  
✅ **Route Middleware** - Unauthorized access prevented  
✅ **Input Validation** - All inputs validated on server side  
✅ **Error Handling** - Secure error messages (no database info leaked)  

## Testing the Application

1. **Test Login:**
   ```
   Email: test@example.com
   Password: password123
   ```

2. **Test Registration:**
   - Create a new account with unique email
   - Set password (minimum 8 characters)
   - Confirm password matches
   - System automatically logs you in

3. **Test Protected Routes:**
   - Try accessing `/dashboard` without logging in (redirects to `/login`)
   - Login and access `/dashboard` (works)
   - Logout and try again (redirects to `/login`)

## Future Enhancements

- Email verification
- Password reset functionality
- Social authentication (LinkedIn OAuth)
- Two-factor authentication
- User profile management
- Admin panel for user management
