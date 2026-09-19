# MarketNest

**Discover. List. Connect.**

MarketNest is a modern, production-quality Laravel marketplace web application where users can register, create listings for products and services, browse by category and city, and connect with other users. Built with clean architecture, responsive design, and comprehensive features.

## Features

- **User Authentication**: Secure registration and login with password hashing
- **Listing Management**: Create, edit, delete listings with full CRUD operations
- **Image Upload**: Support for multiple images per listing with storage management
- **Category & Subcategory**: Organized marketplace with hierarchical categories
- **Location Hierarchy**: Countries → States → Cities → Areas
- **Search & Filters**: Advanced search with keyword, category, city, price range filters
- **City Browsing**: Browse listings by city
- **City + Category**: Filter listings by city and category combination
- **Favorites/Wishlist**: Save favorite listings for later
- **Responsive Design**: Mobile-first design that works on all devices
- **Dashboard**: User dashboard with statistics and listing management
- **SEO Friendly**: Dynamic titles, meta descriptions, breadcrumbs, clean URLs
- **Status Management**: Draft, Published, Sold, Inactive statuses
- **View Counter**: Track listing popularity with view counts
- **Authorization**: Users can only edit/delete their own listings
- **Form Validation**: Strong server-side validation with custom rules

## Technology Stack

- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: MySQL
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Build Tool**: Vite
- **Authentication**: Laravel native
- **ORM**: Eloquent
- **Validation**: Form Requests
- **Testing**: Pest (Laravel's testing framework)

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL 5.7+ or MariaDB
- Git

## Installation

1. **Clone the repository** (or extract the provided files)
   ```bash
   git clone <repository-url>
   cd marketnest
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Copy environment file**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Configure database in .env**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=marketnest
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database** (creates demo data)
   ```bash
   php artisan db:seed
   ```

8. **Create storage link** (for uploaded images)
   ```bash
   php artisan storage:link
   ```

9. **Install frontend dependencies**
   ```bash
   npm install
   ```

10. **Build frontend assets**
    ```bash
    npm run build
    ```

11. **Start the development server**
    ```bash
    php artisan serve
    ```

The application should now be accessible at `http://localhost:8000`

## Demo Credentials

**Email**: demo@marketnest.test  
**Password**: password

You can use these credentials to log in and test creating, editing, and managing listings.

## Database Schema

### Key Tables

- **users**: Registered users
- **categories**: Product/service categories (Electronics, Vehicles, Property, etc.)
- **subcategories**: Subcategories within each category
- **countries**: Countries (India, etc.)
- **states**: States/provinces
- **cities**: Cities
- **areas**: Neighborhoods/areas within cities
- **listings**: Main marketplace listings
- **listing_images**: Images for listings
- **favorites**: User favorites/wishlist

## Main Routes

### Public Routes
- `/` - Homepage
- `/search` - Search listings
- `/categories` - Browse all categories
- `/category/{slug}` - View category listings
- `/cities` - Browse all cities
- `/city/{slug}` - View city listings
- `/{city}/{category}` - View listings by city and category
- `/listing/{slug}` - View individual listing

### Authentication Routes
- `/register` - User registration
- `/login` - User login

### Authenticated Routes
- `/dashboard` - User dashboard
- `/my-listings` - User's listings
- `/listings/create` - Create new listing
- `/listings/{id}/edit` - Edit listing
- `/listings/{id}` - Delete listing
- `/favorites` - View favorites
- `/favorites/{id}/toggle` - Add/remove favorite

## API Endpoints (AJAX)

- `GET /api/states?country_id=1` - Get states for a country
- `GET /api/cities?state_id=1` - Get cities for a state
- `GET /api/areas?city_id=1` - Get areas for a city
- `GET /api/subcategories?category_id=1` - Get subcategories for a category

## Models & Relationships

- **User** → hasMany(Listing), hasMany(Favorite)
- **Listing** → belongsTo(User, Category, Subcategory, Country, State, City, Area), hasMany(ListingImage, Favorite)
- **Category** → hasMany(Subcategory, Listing)
- **Subcategory** → belongsTo(Category), hasMany(Listing)
- **Country** → hasMany(State, Listing)
- **State** → belongsTo(Country), hasMany(City, Listing)
- **City** → belongsTo(State), hasMany(Area, Listing)
- **Area** → belongsTo(City), hasMany(Listing)
- **ListingImage** → belongsTo(Listing)
- **Favorite** → belongsTo(User, Listing)

## Project Structure

```
marketnest/
├── app/
│   ├── Models/              # Eloquent models
│   ├── Http/
│   │   ├── Controllers/     # Application controllers
│   │   ├── Requests/        # Form request validation
│   │   └── Policies/        # Authorization policies
├── database/
│   ├── migrations/          # Database migrations
│   ├── factories/           # Model factories
│   └── seeders/             # Database seeders
├── resources/
│   ├── views/               # Blade templates
│   ├── css/                 # Stylesheets (Tailwind)
│   └── js/                  # JavaScript (Alpine.js)
├── routes/
│   └── web.php              # Web routes
├── public/                  # Public assets
├── storage/                 # File uploads
├── tests/                   # Test files
└── config/                  # Configuration files
```

## Key Features Implementation

### 1. Authentication
- Secure password hashing with Laravel's Hash facade
- Session-based authentication
- Middleware protection for authenticated routes
- CSRF token protection on all forms

### 2. Listing Management
- Rich form validation using Form Requests
- Image upload and storage with validation
- Listing status management (draft, published, sold, inactive)
- SEO-friendly slugs with uniqid fallback to prevent duplicates

### 3. Search & Filtering
- Database-level query optimization with eager loading
- Multiple filter criteria (keyword, category, city, price range)
- Sorting options (newest, oldest, price asc/desc)
- Pagination with filter preservation

### 4. Location System
- Hierarchical location structure using foreign keys
- Dependent dropdowns with AJAX population
- Efficient queries with whereHas and eager loading

### 5. Security
- Authorization policies for user-specific operations
- SQL injection prevention through Eloquent ORM
- XSS protection through Blade escaping
- Mass assignment protection with fillable/guarded
- Secure file uploads with validation

### 6. Performance
- Eager loading to prevent N+1 queries
- Database indexes on frequently queried fields
- Query scopes for reusable query logic
- Pagination for large result sets

### 7. UI/UX
- Responsive design using Tailwind CSS
- Reusable Blade components
- Smooth transitions and hover effects
- Mobile-first approach
- Clear navigation and breadcrumbs
- Empty state messages

## Testing

Run the test suite with:

```bash
php artisan test
```

The test suite includes:
- User registration and login tests
- Listing CRUD operations
- Authorization tests
- Search and filtering tests
- Validation tests
- City and category page tests

## Deployment Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Ensure `storage/` and `bootstrap/cache/` are writable
- [ ] Set up proper database backups
- [ ] Enable HTTPS
- [ ] Configure email settings for notifications
- [ ] Set up file upload limits

## Future Improvements

- Real-time messaging between buyers and sellers
- Admin panel for moderation
- User profiles with ratings and reviews
- Email notifications
- Advanced analytics
- Payment integration
- Saved searches and alerts
- Bulk operations
- API for mobile app
- Social media sharing
- Wishlist export
- Comparison feature

## Assignment Requirement Mapping

This implementation satisfies all core assignment requirements:

| Requirement | Implementation |
|-------------|-----------------|
| User registration | `/register` route with Auth |
| Add products/services | `/listings/create` - ListingController |
| Product/Service field | `listings.listing_type` enum |
| Name field | `listings.title` |
| Detail field | `listings.description` |
| Category | `categories` table & relationships |
| Subcategory | `subcategories` table & relationships |
| Country/State/City/Area | Location hierarchy tables |
| Price | `listings.price` decimal field |
| Listing appears on frontend | Published listings on all pages |
| Category page | `/category/{slug}` CategoryController |
| City page | `/city/{slug}` CityController |
| City + Category page | `/{city}/{category}` route |
| Individual listing page | `/listing/{slug}` route |

## License

MIT License - feel free to use this project as a base for your own applications.

## Support

For issues or questions, please check the code comments or Laravel documentation at https://laravel.com/docs

---

Built with ❤️ for the Laravel internship assignment.
