# FitLife - Fitness & Nutrition Web Application

FitLife is a comprehensive fitness and nutrition web application built with PHP, designed to help users track their workouts, manage diet plans, and achieve their health goals. The application features an intuitive admin panel for content management and a user-friendly interface for accessing fitness resources.

## 🚀 Features

### For Users
- **🏃 Exercise Library**: Browse detailed exercise instructions with step-by-step guides
- **🥗 Diet Plans**: Access comprehensive diet plans (Keto, Vegan, Mediterranean, Low-Carb)
- **📊 Calculators**: BMI and Calorie calculators for health assessment
- **👤 User Profiles**: Personal profile management with health data tracking
- **🔐 Authentication**: Secure login/register system with Google OAuth integration

### For Administrators
- **📝 Content Management**: Full CRUD operations for exercises and diet plans
- **🖼️ Media Management**: Upload and manage images for recipes and exercise steps
- **👥 User Management**: Manage user accounts, roles, and permissions
- **📈 Analytics**: Monitor user engagement and content performance

## 🛠️ Technology Stack

- **Backend**: PHP 8.2+
- **Database**: MySQL 8.0+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Custom MVC architecture
- **Authentication**: Google OAuth 2.0
- **Dependencies**: Composer (Google API Client, Guzzle HTTP)

## 📋 Prerequisites

Before you begin, ensure you have the following installed:
- **XAMPP** (Apache, MySQL, PHP 8.2+)
- **Composer** (PHP dependency manager)
- **Git** (for version control)

## 🚀 Installation & Setup

### Step 1: Install XAMPP

1. Download and install [XAMPP](https://www.apachefriends.org/download.html)
2. Start Apache and MySQL services from the XAMPP Control Panel
3. Verify installation by visiting `http://localhost`

### Step 2: Clone the Repository

```bash
git clone <your-repository-url>
cd native
```

### Step 3: Install Dependencies

```bash
composer install
```

### Step 4: Database Setup

1. **Create Database**:
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Create a new database named `native`

2. **Import Database Schema**:
   ```sql
   -- Option 1: Using phpMyAdmin
   -- Import the native.sql file through phpMyAdmin interface
   
   -- Option 2: Using MySQL command line
   mysql -u root -p native < native.sql
   ```

3. **Verify Database Configuration**:
   - Check `Core/Config.php` for database settings
   - Default configuration:
     ```php
     'db' => [
         'host' => 'localhost',
         'name' => 'native',
         'user' => 'root',
         'password' => ''  // Empty for XAMPP default
     ]
     ```

### Step 5: Configure Google OAuth (Optional)

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Update `Core/Config.php`:
   ```php
   'google' => [
       'client_id' => 'your_google_client_id',
       'client_secret' => 'your_google_client_secret',
       'redirect_uri' => 'http://localhost/native/google-auth/google-callback.php'
   ]
   ```

### Step 6: Set Up File Permissions

```bash
# Create upload directories
mkdir -p uploads/images
mkdir -p uploads/videos

# Set proper permissions (Windows)
# Right-click folders → Properties → Security → Full Control

# Set proper permissions (Linux/Mac)
chmod 755 uploads/
chmod 755 uploads/images/
chmod 755 uploads/videos/
```

### Step 7: Start the Application

1. Ensure XAMPP services are running
2. Navigate to `http://localhost/native` in your browser
3. You should see the FitLife homepage

## 📊 Database Migration

### Initial Setup
The `native.sql` file contains the complete database schema with sample data:

```sql
-- Main tables created:
- users (user accounts and authentication)
- user_data (user health profiles)
- diet_plans (diet plan information)
- diet_features, diet_foods, diet_meal_plans, diet_recipes, diet_tips
- exercises (exercise information)
- exercise_benefits, exercise_muscles, exercise_steps, exercise_equipment, exercise_tips
```

### Sample Data Included
- 4 diet plans (Keto, Vegan, Mediterranean, Low-Carb)
- 3 sample exercises (Push-ups, Plank, Burpees)
- Sample meal plans and recipes
- Test user data

### Adding More Sample Data

1. **Add Sample Exercises**:
   `exercise_migration.sql` import to *PhpMyAdmin* to generate more sample data for exercise

2. **Add Admin User**
    `create_admin_user.php` execute this file by `php` command
    but before that, add credentials as you want.

## 🎯 Usage Guide

### For Administrators

1. **Access Admin Panel**:
   - Navigate to `http://localhost/native/admin-control`
   - Login with admin credentials

2. **Manage Diet Plans**:
   - Go to Diet Management
   - Select diet type (Keto, Vegan, etc.)
   - Edit content, add recipes, upload images
   - Save changes

3. **Manage Exercises**:
   - Go to Exercise Management
   - Select exercise type
   - Add steps, equipment, tips
   - Upload exercise and step images

4. **Manage Users**:
   - View all registered users
   - Edit user roles and status
   - Delete inactive accounts

### For Users

1. **Browse Exercises**:
   - Visit `http://localhost/native/exercises`
   - Click on any exercise for detailed instructions

2. **Explore Diet Plans**:
   - Visit diet plan pages (e.g., `http://localhost/native/keto-plans`)
   - View meal plans, recipes, and tips

3. **Use Calculators**:
   - BMI Calculator: `http://localhost/native/bmi-calculator`
   - Calorie Calculator: `http://localhost/native/calorie-calculator`

## 🔧 Configuration

### Environment Variables
Update `Core/Config.php` for your environment:

```php
'app' => [
    'root' => '/native',  // Change if different path
    'base_url' => 'http://localhost/native'  // Update for production
]
```

### File Upload Settings
- Maximum image size: 5MB
- Maximum video size: 50MB
- Supported formats: JPEG, PNG, GIF, WebP (images), MP4, WebM, OGG, AVI, MOV (videos)

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**:
   - Verify MySQL is running in XAMPP
   - Check database credentials in `Core/Config.php`
   - Ensure database `native` exists

2. **File Upload Issues**:
   - Check `uploads/` directory permissions
   - Verify PHP upload limits in `php.ini`
   - Ensure directory exists and is writable

3. **Google OAuth Not Working**:
   - Verify client credentials in `Core/Config.php`
   - Check redirect URI matches Google Console settings
   - Ensure Google+ API is enabled

4. **Images Not Displaying**:
   - Check file paths in database
   - Verify image files exist in `uploads/images/`
   - Clear browser cache

### Debug Mode
Enable error reporting by adding to `public/index.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📁 Project Structure

```
native/
├── Core/                 # Core framework classes
│   ├── Config.php       # Application configuration
│   ├── Database.php     # Database connection
│   ├── Router.php       # URL routing
│   └── ...
├── Http/                # HTTP layer
│   ├── Controllers/     # Application controllers
│   └── Middlewares/     # Request middlewares
├── views/               # HTML templates
│   ├── admin/          # Admin panel views
│   └── ...
├── public/             # Public assets
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript files
│   ├── assets/        # Static assets
│   └── uploads/       # User uploaded files
├── vendor/            # Composer dependencies
├── routes.php         # Route definitions
├── native.sql         # Database schema
└── composer.json      # PHP dependencies
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

<!-- ## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details. -->

## 📞 Support

For support and questions:
- Create an issue in the repository
- Check the troubleshooting section above
- Review the code documentation in comments

## 🔄 Updates

### Recent Updates
- ✅ Fixed recipe image persistence in admin panel
- ✅ Enhanced exercise step image management
- ✅ Improved file upload handling
- ✅ Added comprehensive error handling

### Planned Features
> *We're happy to share with us your thoughts*

---

**Happy Coding! 🚀**

For more detailed setup instructions, visit: [Setup Guide](https://www.notion.so/How-to-setup-257c76ebd73480829de8c324589a730d)# FitLife
