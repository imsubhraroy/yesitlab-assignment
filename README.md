# Laravel User Management System - Installation Guide

## Requirements
- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Node.js & NPM (optional for Tailwind)

## Installation Steps

### 1. Create Laravel Project (if not already created)
```bash
composer create-project laravel/laravel user-management
cd user-management
```

### 2. Database Configuration
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=user_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Create Database
```bash
mysql -u root -p
CREATE DATABASE user_management;
exit;
```

### 4. Install GetID3 Library for Audio Length
Download getID3 from: https://github.com/JamesHeinrich/getID3

Extract and place the `getid3` folder in `app/Helpers/getid3/`

Or use Composer:
```bash
composer require james-heinrich/getid3
```

If using composer, update the UserController.php audio length method:
```php
// Change this line:
require_once(app_path('Helpers/getid3/getid3.php'));

// To this:
use getID3;
```

### 5. Create Storage Link
```bash
php artisan storage:link
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Start Development Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## File Structure

```
app/
├── Http/Controllers/UserController.php
├── Models/User.php

database/migrations/
└── xxxx_create_users_table.php

resources/views/
├── layouts/layout.blade.php
└── users/
    ├── index.blade.php
    ├── create.blade.php
    └── edit.blade.php
├── audio-length.blade.php
└── calculate-distance.blade.php

routes/web.php
```

## Features Implemented

### 1. User CRUD Operations ✓
- **Create**: Add new users with validation
- **Read**: Display users in a table with pagination
- **Update**: Edit existing user details
- **Delete**: Remove users with confirmation
- **Export**: Download all users as CSV

### 2. Form Validations ✓
- **Name**: Only letters (a-z, A-Z) and spaces
- **Email**: Valid email format with uniqueness check
- **Mobile**: Exactly 10 digits (0-9)
- **Profile Pic**: PNG, JPG, JPEG only
- **Password**: Minimum 6 characters, hashed storage

### 3. Audio Length Calculator ✓
- Upload audio files (MP3, WAV, OGG, M4A, AAC)
- Calculate and display play time
- Shows duration in minutes:seconds format

### 4. Distance Calculator ✓
- Input two locations (latitude, longitude)
- Uses Haversine formula for accurate distance
- Displays results in kilometers and miles

## Usage

### Adding a User
1. Click "Add New User" button
2. Fill in all required fields
3. Upload profile picture (image preview available)
4. Click "Create User"

### Editing a User
1. Click "Edit" next to any user
2. Modify fields as needed
3. Upload new profile picture (optional)
4. Update password (optional)
5. Click "Update User"

### Deleting a User
1. Click "Delete" next to any user
2. Confirm deletion in popup
3. User and their profile picture will be removed

### Exporting Users
1. Click "Export CSV" button
2. CSV file will download automatically with all user data

### Audio Length
1. Click "Choose File" in Audio Length Calculator section
2. Select an audio file
3. Click "Calculate Length"
4. Duration will be displayed below

### Distance Calculator
1. Enter latitude and longitude for two locations
2. Click "Calculate Distance"
3. Distance in km and miles will be displayed

## Notes
- Profile pictures are stored in `storage/app/public/profile_pics/`
- All passwords are hashed using bcrypt
- Form validations work on both client and server side
- Responsive design using Tailwind CSS
- Success/error messages auto-hide after 5 seconds

## Testing Examples

### Audio Length Test
- Upload any MP3/WAV file
- Expected: Shows duration like "3:45" (3 minutes 45 seconds)

### Distance Calculator Test
Example coordinates:
- New York: Lat 40.7128, Lng -74.0060
- Los Angeles: Lat 34.0522, Lng -118.2437
- Expected: ~3944 km or ~2451 miles

## Troubleshooting

### Profile picture not displaying
```bash
php artisan storage:link
```

### Audio length not working
- Ensure getID3 library is installed
- Check file upload limits in php.ini

### Permission denied errors
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Database connection issues
- Verify `.env` database credentials
- Ensure MySQL service is running
- Check database exists

## Time Estimation
- User CRUD with validation: ~3 hours ✓
- Audio length function: ~1 hour ✓
- Distance calculator function: ~1 hour ✓
- **Total**: ~5 hours

All requirements have been successfully implemented!
