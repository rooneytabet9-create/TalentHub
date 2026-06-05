# TalentHub Quick Start Guide

## What Was Created

### 1. Enterprise Management System
Complete CRUD (Create, Read, Update, Delete) system for managing enterprises:
- **Admin Dashboard**: View all registered enterprises
- **Create Enterprise**: Register new companies with full details
- **Edit Enterprise**: Update enterprise information
- **View Details**: See complete enterprise profile
- **Delete Enterprise**: Remove companies and associated accounts

### 2. Three-Tier User Role System
- **Admin** - Manages enterprises, system overview
- **Enterprise** - Companies posting jobs
- **Freelancers** - Independent contractors

### 3. New Pages
- **Upwork Page** (`/upwork`) - Browse available jobs and projects
- **Details Page** (`/details`) - View detailed project information

### 4. Removed
- Interview rounds have been removed from the system

## Getting Started

### Step 1: Run Migrations
Execute the database migration to create the `enterprises` table:
```bash
cd c:\Users\terra\Desktop\TalentHub
php artisan migrate
```

### Step 2: Start Laravel Server
```bash
php artisan serve
```
Server will start at `http://localhost:8000`

### Step 3: Create Admin User (Optional)
Open Laravel Tinker to create an admin account:
```bash
php artisan tinker
```

Then paste this code:
```php
App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('admin123'),
    'role' => 'admin'
]);
```

### Step 4: Set Up File Storage (For Logo Uploads)
```bash
php artisan storage:link
```

## Access URLs

### Admin Panel
- **Enterprise Listing**: `http://localhost:8000/enterprises`
- **Create Enterprise**: `http://localhost:8000/enterprises/create`
- **Edit Enterprise**: `http://localhost:8000/enterprises/{id}/edit`
- **View Enterprise**: `http://localhost:8000/enterprises/{id}`

### Public Pages
- **Upwork Jobs**: `http://localhost:8000/upwork`
- **Project Details**: `http://localhost:8000/details`
- **Home**: `http://localhost:8000/`

## File Structure

```
app/
├── Models/
│   ├── User.php (Enhanced with role methods)
│   └── Enterprise.php (NEW)
├── Http/
│   └── Controllers/
│       └── EnterpriseController.php (NEW)

database/
├── migrations/
│   └── 2026_04_27_000000_create_enterprises_table.php (NEW)

resources/views/
├── layouts/
│   └── app.blade.php (NEW - Main layout)
├── admin/
│   └── enterprises/ (NEW)
│       ├── index.blade.php
│       ├── create.blade.php
│       ├── edit.blade.php
│       └── show.blade.php
├── upwork.blade.php (NEW)
└── details.blade.php (NEW)

routes/
└── web.php (UPDATED with enterprise routes)
```

## Database Schema

### Enterprises Table
```
id (Primary Key)
user_id (Foreign Key → Users)
name, email, phone, website
description, industry, company_size
address, city, state, country
logo (image file path)
status (active/inactive/suspended)
timestamps
```

### Users Table (Enhanced)
- Added `role` field: admin, enterprise, freelancer
- Added methods: isAdmin(), isEnterprise(), isFreelancer()
- Added relation: enterprise()

## Enterprise Features

### Create Enterprise
- Automatically creates a user account
- Default password: `enterprise123`
- Validates all required fields
- Uploads logo file

### Edit Enterprise
- Update all enterprise details
- Change status (active, inactive, suspended)
- Update associated user info
- Replace logo

### Delete Enterprise
- Removes enterprise record
- Removes associated user account
- Cascading delete

## Validation Rules

All forms include validation:
- **Name**: Required, max 255 characters
- **Email**: Required, unique, valid format
- **Phone**: Optional, max 20 characters
- **Website**: Optional, valid URL format
- **Logo**: Optional image file, max 2MB
- **Description**: Optional text field
- Industry, Company Size: Optional strings
- Address fields: Optional, max 255 characters

## User Role Methods

Use these in your code to check roles:

```php
// In your controller or view
if (auth()->user()->isAdmin()) {
    // Admin-only code
}

if (auth()->user()->isEnterprise()) {
    // Enterprise-only code
}

if (auth()->user()->isFreelancer()) {
    // Freelancer-only code
}

// Get enterprise for a user
$enterprise = auth()->user()->enterprise;
```

## Sample Test Data

Create test enterprises through the admin panel:
1. Navigate to `http://localhost:8000/enterprises`
2. Click "New Enterprise" button
3. Fill in the form with sample data
4. Upload a logo (optional)
5. Click "Create Enterprise"

## Troubleshooting

### Migration Fails
- Ensure database is created and credentials in `.env` are correct
- Run `php artisan migrate:refresh` to reset

### Logo Upload Not Working
- Ensure storage link is created: `php artisan storage:link`
- Check `storage/app/public/` folder exists and is writable

### Routes Not Found
- Clear route cache: `php artisan route:clear`
- Clear config: `php artisan config:clear`

### Database Errors
- Check database connection in `.env`
- Ensure database user has proper permissions
- Run migrations: `php artisan migrate`

## Next Steps

1. **Implement Authentication** - Protect routes with auth middleware
2. **Add Authorization** - Use policies for role-based access
3. **Job System** - Let enterprises post jobs
4. **Applications** - Track freelancer applications
5. **Messaging** - Enable communication between users
6. **Payments** - Integrate payment processing
7. **Ratings** - Add review and rating system

## Support

For more information, see `IMPLEMENTATION_SUMMARY.md` in the project root.
