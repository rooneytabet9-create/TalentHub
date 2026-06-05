# TalentHub - Technical Reference

## Complete Route Map

### Enterprise Routes (CRUD)
```
GET    /enterprises              → index (List all)
GET    /enterprises/create       → create (Show form)
POST   /enterprises              → store (Save new)
GET    /enterprises/{id}         → show (View details)
GET    /enterprises/{id}/edit    → edit (Edit form)
PUT    /enterprises/{id}         → update (Save changes)
DELETE /enterprises/{id}         → destroy (Delete)

// Admin-prefixed versions (same functionality)
GET    /admin/enterprises        → admin.enterprises.index
GET    /admin/enterprises/create → admin.enterprises.create
POST   /admin/enterprises        → admin.enterprises.store
GET    /admin/enterprises/{id}   → admin.enterprises.show
GET    /admin/enterprises/{id}/edit → admin.enterprises.edit
PUT    /admin/enterprises/{id}   → admin.enterprises.update
DELETE /admin/enterprises/{id}   → admin.enterprises.destroy
```

### Legacy & New Pages
```
GET    /                         → Home page
GET    /upwork                   → Jobs listing page
GET    /details                  → Project details page
GET    /dashboard                → Dashboard
GET    /jobs                     → Jobs list (old)
GET    /jobs/create              → Create job (old)
GET    /candidates               → Candidates (old)
GET    /applications             → Applications (old)
GET    /interviews               → Interviews (old - kept for backwards compat)
GET    /offers                   → Offers (old)
GET    /reports                  → Reports (old)
```

## Controller Methods Reference

### EnterpriseController

#### index()
**Returns**: Paginated enterprise list (15 per page)
**View**: `admin.enterprises.index`
**Variables**: `$enterprises` (Collection)
**Abilities**: View all enterprises with user details

```php
public function index()
{
    $enterprises = Enterprise::with('user')->paginate(15);
    return view('admin.enterprises.index', compact('enterprises'));
}
```

#### create()
**Returns**: Create form view
**View**: `admin.enterprises.create`
**Abilities**: Display enterprise creation form

```php
public function create()
{
    return view('admin.enterprises.create');
}
```

#### store()
**Request**: POST to `/enterprises`
**Validation**:
- name: required, string, max:255
- email: required, email, unique:enterprises
- phone: nullable, string, max:20
- website: nullable, url
- description: nullable, string
- industry: nullable, string, max:100
- company_size: nullable, string, max:100
- address: nullable, string, max:255
- city, state, country: nullable, string, max:100
- logo: nullable, image, mimes:jpeg,png,jpg,gif, max:2048

**Actions**:
1. Creates user account with role='enterprise'
2. Stores logo file to `storage/app/public/enterprises/`
3. Creates enterprise record
4. Returns to enterprise index with success message

```php
public function store(Request $request)
{
    // Validation happens here
    // User created with bcrypt('enterprise123')
    // File uploaded if provided
    // Enterprise created
}
```

#### show()
**Returns**: Enterprise details view
**View**: `admin.enterprises.show`
**Variables**: `$enterprise` (Model)
**Displays**: All enterprise information including logo

```php
public function show(Enterprise $enterprise)
{
    return view('admin.enterprises.show', compact('enterprise'));
}
```

#### edit()
**Returns**: Edit form view
**View**: `admin.enterprises.edit`
**Variables**: `$enterprise` (Model)
**Form**: Pre-filled with current data

```php
public function edit(Enterprise $enterprise)
{
    return view('admin.enterprises.edit', compact('enterprise'));
}
```

#### update()
**Request**: PUT to `/enterprises/{id}`
**Additional Validation**: 
- email: unique check excluding current record
- status: required, in:active,inactive,suspended
- Updates user email and name if changed

**Actions**:
1. Updates enterprise record
2. Updates associated user record
3. Replaces logo if new file provided
4. Returns to show view with success message

```php
public function update(Request $request, Enterprise $enterprise)
{
    // Validates
    // Updates enterprise
    // Updates user
    // Returns to show view
}
```

#### destroy()
**Request**: DELETE to `/enterprises/{id}`
**Cascade Actions**:
1. Deletes enterprise record
2. Deletes associated user account

**Returns**: Redirects to enterprise index with success message

```php
public function destroy(Enterprise $enterprise)
{
    $user = $enterprise->user;
    $enterprise->delete();
    $user->delete();
    // Redirect with success
}
```

## Model Methods Reference

### User Model

#### Role Checking Methods
```php
// Check if admin
if ($user->isAdmin()) { }

// Check if enterprise
if ($user->isEnterprise()) { }

// Check if freelancer
if ($user->isFreelancer()) { }
```

#### Relations
```php
// Get associated enterprise
$enterprise = $user->enterprise();

// Examples
$admin = User::where('role', 'admin')->first();
$enterprises = User::where('role', 'enterprise')->with('enterprise')->get();
```

### Enterprise Model

#### Relations
```php
// Get owning user
$user = $enterprise->user();

// Access user data
$enterprise->user->name;
$enterprise->user->email;
```

#### Attributes
```php
$enterprise->name;           // String
$enterprise->email;          // String
$enterprise->phone;          // String|null
$enterprise->website;        // String|null
$enterprise->description;    // Text|null
$enterprise->industry;       // String|null
$enterprise->company_size;   // String|null
$enterprise->address;        // String|null
$enterprise->city;           // String|null
$enterprise->state;          // String|null
$enterprise->country;        // String|null
$enterprise->logo;           // String|null (file path)
$enterprise->status;         // String (active|inactive|suspended)
$enterprise->created_at;     // Carbon instance
$enterprise->updated_at;     // Carbon instance
```

#### Query Examples
```php
// Get all active enterprises
$active = Enterprise::where('status', 'active')->get();

// Get enterprises by industry
$tech = Enterprise::where('industry', 'Technology')->get();

// Get enterprises with user
$enterprises = Enterprise::with('user')->paginate(20);

// Search by name or email
$results = Enterprise::where('name', 'like', '%Tech%')
    ->orWhere('email', 'like', '%example%')
    ->get();

// Get enterprises by status
$active = Enterprise::where('status', 'active')->count();
$inactive = Enterprise::where('status', 'inactive')->count();
```

## File Upload Handling

### Logo Upload Process
1. File validated: image file, max 2MB
2. File stored to: `storage/app/public/enterprises/`
3. Path saved to database: `$enterprise->logo`
4. Access URL: `asset('storage/' . $enterprise->logo)`

### Storage Setup
```bash
# Create symbolic link
php artisan storage:link

# Files accessible at: /storage/enterprises/[filename]
```

## Validation Messages

Default Laravel validation messages with field names:
- "The name field is required"
- "The email has already been taken"
- "The email field must be a valid email"
- "The logo field must be an image"
- "The logo field must not be greater than 2048 kilobytes"

## Blade Template Helpers

### Enterprise List in View
```php
@forelse ($enterprises as $enterprise)
    {{ $enterprise->name }}
    {{ $enterprise->email }}
    {{ $enterprise->status }}
    <img src="{{ asset('storage/' . $enterprise->logo) }}" />
@empty
    No enterprises found
@endforelse
```

### Route Helpers
```php
// Generate URLs
route('enterprises.index')          // /enterprises
route('enterprises.create')         // /enterprises/create
route('enterprises.store')          // POST /enterprises
route('enterprises.show', $id)      // /enterprises/{id}
route('enterprises.edit', $id)      // /enterprises/{id}/edit
route('enterprises.update', $id)    // PUT /enterprises/{id}
route('enterprises.destroy', $id)   // DELETE /enterprises/{id}
```

## Database Queries

### Create Enterprise with User
```php
// In controller store method:
$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => bcrypt('enterprise123'),
    'role' => 'enterprise',
]);

$enterprise = Enterprise::create([
    'user_id' => $user->id,
    'name' => $request->name,
    'email' => $request->email,
    // ... other fields
]);
```

### Update Enterprise and User
```php
$enterprise->update($validated);
$enterprise->user->update([
    'name' => $request->name,
    'email' => $request->email,
]);
```

### Delete Enterprise and User
```php
$user = $enterprise->user;
$enterprise->delete();
$user->delete();
```

### Complex Queries
```php
// Get enterprises with their creators
$enterprises = Enterprise::with('user')
    ->where('status', 'active')
    ->orderBy('created_at', 'desc')
    ->paginate(15);

// Count by status
$stats = [
    'active' => Enterprise::where('status', 'active')->count(),
    'inactive' => Enterprise::where('status', 'inactive')->count(),
    'suspended' => Enterprise::where('status', 'suspended')->count(),
];

// Recent enterprises
$recent = Enterprise::latest()->take(10)->get();
```

## Error Handling

### Validation Errors
Errors are automatically displayed in views with form field highlighting:
```php
@if ($errors->any())
    <div class="error-message">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
```

### Missing Enterprise (404)
If enterprise ID doesn't exist, Laravel automatically returns 404:
```php
// If not found, returns 404
public function show(Enterprise $enterprise)
{
    return view('admin.enterprises.show', compact('enterprise'));
}
```

## Security Notes

1. **CSRF Protection**: All forms include `@csrf` token
2. **Password Hashing**: User passwords always hashed with bcrypt
3. **Mass Assignment**: Only fillable fields can be mass-assigned
4. **File Validation**: Logo files validated as images
5. **Email Uniqueness**: Email fields have unique constraints

## Performance Considerations

1. **Pagination**: 15 enterprises per page to prevent memory issues
2. **Eager Loading**: `with('user')` prevents N+1 query problems
3. **Indexing**: Email fields indexed for faster lookups
4. **File Size**: Max 2MB limit on logo uploads

## Environment Setup

### .env Configuration
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=talent_hub
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

## Testing Examples

### Test Create Enterprise
```php
$response = $this->post('/enterprises', [
    'name' => 'Test Company',
    'email' => 'test@example.com',
    'industry' => 'Technology',
    'company_size' => '11-50',
]);

$this->assertDatabaseHas('enterprises', [
    'name' => 'Test Company',
    'email' => 'test@example.com',
]);
```

## API Response Data

### Enterprise Index Response (in view)
```php
$enterprises = [
    [
        'id' => 1,
        'user_id' => 1,
        'name' => 'Company Name',
        'email' => 'company@example.com',
        'status' => 'active',
        'user' => User object,
        'created_at' => '2026-04-27 10:00:00',
        'updated_at' => '2026-04-27 10:00:00',
    ],
    // ...
]
```
