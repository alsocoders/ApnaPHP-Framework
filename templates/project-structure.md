# ApnaPHP Project Structure

This template shows the complete project structure for an ApnaPHP application.

## Directory Structure

```
my-app/
├── .env                          # Environment variables
├── .gitignore                   # Git ignore file
├── composer.json                # Composer dependencies
├── composer.lock                # Composer lock file
├── README.md                    # Project documentation
├── app/                         # Application code
│   ├── api/                     # API routes
│   │   ├── auth/
│   │   │   └── route.apna.php   # Authentication API
│   │   ├── users/
│   │   │   └── route.apna.php   # Users API
│   │   └── posts/
│   │       └── route.apna.php   # Posts API
│   ├── dashboard/               # Dashboard pages
│   │   ├── layout.apna.php      # Dashboard layout
│   │   └── page.apna.php        # Dashboard home
│   ├── profile/
│   │   ├── [id]/                # Dynamic route
│   │   │   └── page.apna.php    # User profile page
│   │   └── page.apna.php        # Profile listing
│   ├── layout.apna.php          # Root layout
│   └── page.apna.php            # Home page
├── config/                      # Configuration files
│   ├── app.php                  # Application config
│   └── database.php             # Database config
├── models/                      # Eloquent models
│   ├── User.php                 # User model
│   ├── Post.php                 # Post model
│   └── Comment.php              # Comment model
├── public/                      # Public assets
│   ├── index.php                # Entry point
│   ├── css/                     # Stylesheets
│   ├── js/                      # JavaScript
│   └── images/                  # Images
├── storage/                     # Storage directory
│   ├── cache/                   # Cache files
│   ├── logs/                    # Log files
│   ├── uploads/                 # Uploaded files
│   │   ├── images/
│   │   └── documents/
│   └── database/                # Database files (SQLite)
└── tests/                       # Test files
    ├── Unit/                    # Unit tests
    ├── Feature/                 # Feature tests
    └── TestCase.php             # Base test case
```

## Key Files

### .env
```env
APP_NAME="My ApnaPHP App"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:3000
APP_TIMEZONE=UTC

DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=my_app
DB_USERNAME=root
DB_PASSWORD=password
```

### composer.json
```json
{
    "name": "mycompany/my-app",
    "description": "My ApnaPHP Application",
    "type": "project",
    "require": {
        "php": ">=8.1",
        "alsocoder/apnaphp": "^1.0"
    },
    "require-dev": {
        "phpunit/phpunit": "^10.0"
    },
    "autoload": {
        "psr-4": {
            "App\\": "models/"
        }
    },
    "scripts": {
        "serve": "php apna serve",
        "test": "phpunit"
    }
}
```

### .gitignore
```
/vendor/
/node_modules/
.env
/storage/logs/*
/storage/cache/*
/storage/uploads/*
!.gitkeep
composer.lock
```

## Usage

1. Copy this structure to create a new project
2. Update `.env` with your configuration
3. Run `composer install`
4. Start development with `php apna serve`
