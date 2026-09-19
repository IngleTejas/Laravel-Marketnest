# MarketNest - Installation Guide

This guide will help you set up the MarketNest application on a machine with PHP and Laravel installed.

## Prerequisites

Ensure your system has:
- **PHP 8.2 or higher**
- **MySQL 5.7+ or MariaDB**
- **Composer** (PHP package manager)
- **Node.js** and **npm** (for frontend assets)
- **Git** (optional, for version control)

## Step-by-Step Installation

### Step 1: Navigate to Project Directory

```bash
cd /path/to/marketnest
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

This will read `composer.json` and install all required PHP packages. The installation may take a few minutes.

### Step 3: Set Up Environment Configuration

Copy the example environment file:
```bash
cp .env.example .env
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

This generates a unique application key required by Laravel.

### Step 5: Configure Database

Open the `.env` file and update the database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=marketnest
DB_USERNAME=root
DB_PASSWORD=your_password
```

Replace:
- `DB_USERNAME` with your MySQL username (usually `root`)
- `DB_PASSWORD` with your MySQL password
- `DB_DATABASE` with your desired database name (create it manually first if needed)

**To create the database in MySQL:**
```bash
mysql -u root -p -e "CREATE DATABASE marketnest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 6: Run Database Migrations

Create the database tables:
```bash
php artisan migrate
```

This will:
- Create the `users` table
- Create the `categories` and `subcategories` tables
- Create the location tables (`countries`, `states`, `cities`, `areas`)
- Create the `listings` and `listing_images` tables
- Create the `favorites` table
- Set up all indexes and relationships

### Step 7: Seed Demo Data

Populate the database with sample data:
```bash
php artisan db:seed
```

This will create:
- Sample users (including demo@marketnest.test)
- All marketplace categories and subcategories
- Location hierarchy (countries, states, cities, areas)
- 40+ sample listings

### Step 8: Create Storage Symlink

Enable public access to uploaded files:
```bash
php artisan storage:link
```

This creates a symbolic link from `storage/app/public` to `public/storage`.

### Step 9: Install Frontend Dependencies

```bash
npm install
```

This installs JavaScript and CSS dependencies from `package.json`.

### Step 10: Build Frontend Assets

Compile Tailwind CSS and JavaScript:

**For development:**
```bash
npm run dev
```

**For production:**
```bash
npm run build
```

This will generate optimized CSS and JavaScript files in the `public` directory.

### Step 11: Start the Development Server

```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

## Verification

After installation, verify everything works:

1. **Open homepage**: Navigate to `http://localhost:8000`
2. **Test login**: Use demo credentials
   - Email: `demo@marketnest.test`
   - Password: `password`
3. **Create a listing**: Click "Post Listing" and create a test listing
4. **Search**: Use the search bar to find listings
5. **Browse categories**: Click on "Categories" and browse listings by category
6. **Browse cities**: Click on "Cities" and browse listings by city

## Running Tests

To run the automated test suite:

```bash
php artisan test
```

Tests will verify:
- User authentication
- Listing CRUD operations
- Search and filtering
- Authorization
- Validation

## Common Issues & Solutions

### Issue: Database connection error
**Solution**: Verify MySQL is running and credentials in `.env` are correct
```bash
mysql -u root -p -e "SELECT 1;"
```

### Issue: "Could not find a matching Composer Install" 
**Solution**: Ensure Composer is in your PATH and try again
```bash
composer install
```

### Issue: "npm: command not found"
**Solution**: Install Node.js from https://nodejs.org/

### Issue: Storage link doesn't exist
**Solution**: Ensure the `storage` directory has write permissions
```bash
chmod -R 775 storage bootstrap/cache
```

### Issue: CSS and JavaScript not loading
**Solution**: Run the build command and clear browser cache
```bash
npm run build
php artisan cache:clear
```

### Issue: 404 errors on all pages except homepage
**Solution**: Ensure the web server is configured for Laravel and `.htaccess` is present in `public/`

## Development Commands

Common Laravel commands during development:

```bash
# Clear all caches
php artisan cache:clear

# Clear configuration cache
php artisan config:clear

# Clear route cache
php artisan route:clear

# Fresh migration (drop and recreate all tables)
php artisan migrate:fresh --seed

# Tinker (interactive shell)
php artisan tinker

# Create a new model
php artisan make:model ModelName -m

# Create a new controller
php artisan make:controller ControllerName
```

## Production Deployment

For production servers:

1. Set environment to production:
   ```bash
   APP_ENV=production
   APP_DEBUG=false
   ```

2. Optimize autoloader:
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

3. Cache configuration:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. Set proper permissions:
   ```bash
   chmod -R 755 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

5. Use a production web server (Apache, Nginx, etc.) instead of `php artisan serve`

## Need Help?

- **Laravel Documentation**: https://laravel.com/docs
- **Tailwind CSS**: https://tailwindcss.com/docs
- **Alpine.js**: https://alpinejs.dev/
- **Project README**: See `README.md` in the project root

## Next Steps

1. Explore the codebase in the `app/` directory
2. Check the routes in `routes/web.php`
3. View the database models in `app/Models/`
4. Review the blade templates in `resources/views/`
5. Customize the application for your needs

Happy coding! 🚀
