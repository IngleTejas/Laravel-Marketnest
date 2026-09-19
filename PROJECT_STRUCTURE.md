# MarketNest - Project Structure

## Overview

This document explains the complete project structure and how the different components work together.

## Directory Structure

```
marketnest/
├── app/                              # Application code
│   ├── Http/
│   │   ├── Controllers/              # Route controllers
│   │   │   ├── HomeController.php
│   │   │   ├── ListingController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── CityController.php
│   │   │   ├── SearchController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── FavoriteController.php
│   │   │   └── Controller.php         # Base controller
│   │   ├── Requests/                 # Form validation
│   │   │   ├── StoreListingRequest.php
│   │   │   └── UpdateListingRequest.php
│   │   └── Policies/                 # Authorization policies
│   │       └── ListingPolicy.php
│   ├── Models/                       # Eloquent models
│   │   ├── User.php
│   │   ├── Listing.php
│   │   ├── Category.php
│   │   ├── Subcategory.php
│   │   ├── Country.php
│   │   ├── State.php
│   │   ├── City.php
│   │   ├── Area.php
│   │   ├── ListingImage.php
│   │   └── Favorite.php
│   └── Providers/                    # Service providers
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/                   # Database migrations
│   │   ├── 2024_01_01_000000_create_users_table.php
│   │   ├── 2024_01_02_000000_create_countries_table.php
│   │   ├── 2024_01_03_000000_create_states_table.php
│   │   ├── 2024_01_04_000000_create_cities_table.php
│   │   ├── 2024_01_05_000000_create_areas_table.php
│   │   ├── 2024_01_06_000000_create_categories_table.php
│   │   ├── 2024_01_07_000000_create_subcategories_table.php
│   │   ├── 2024_01_08_000000_create_listings_table.php
│   │   ├── 2024_01_09_000000_create_listing_images_table.php
│   │   └── 2024_01_10_000000_create_favorites_table.php
│   ├── factories/                    # Model factories for testing
│   │   ├── UserFactory.php
│   │   └── ListingFactory.php
│   └── seeders/                      # Database seeders
│       └── DatabaseSeeder.php
├── resources/
│   ├── views/                        # Blade templates
│   │   ├── layout.blade.php          # Main layout
│   │   ├── home.blade.php            # Homepage
│   │   ├── search.blade.php          # Search results
│   │   ├── dashboard.blade.php       # User dashboard
│   │   ├── my-listings.blade.php     # User's listings
│   │   ├── favorites.blade.php       # Favorites/wishlist
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   ├── listings/
│   │   │   ├── create.blade.php      # Create listing form
│   │   │   ├── edit.blade.php        # Edit listing form
│   │   │   └── show.blade.php        # Listing details
│   │   ├── categories/
│   │   │   ├── index.blade.php       # All categories
│   │   │   └── show.blade.php        # Category listings
│   │   ├── cities/
│   │   │   ├── index.blade.php       # All cities
│   │   │   ├── show.blade.php        # City listings
│   │   │   └── show-with-category.blade.php  # City + category
│   │   └── components/               # Reusable components
│   │       ├── navbar.blade.php
│   │       ├── footer.blade.php
│   │       └── listing-card.blade.php
│   ├── css/
│   │   └── app.css                   # Tailwind CSS imports
│   └── js/
│       └── app.js                    # JavaScript (Alpine.js)
├── routes/
│   └── web.php                       # Web routes
├── storage/
│   ├── app/
│   │   └── public/
│   │       └── listings/             # Uploaded images
│   └── logs/                         # Application logs
├── public/
│   └── storage                       # Symlink to storage/app/public
├── tests/
│   ├── Feature/
│   │   └── ListingTest.php           # Feature tests
│   └── TestCase.php                  # Base test class
├── .env.example                      # Example environment file
├── .gitignore                        # Git ignore rules
├── composer.json                     # PHP dependencies
├── package.json                      # JavaScript dependencies
├── vite.config.js                    # Vite configuration
├── tailwind.config.js                # Tailwind CSS configuration
├── postcss.config.js                 # PostCSS configuration
├── README.md                         # Project documentation
├── INSTALLATION.md                   # Installation guide
└── PROJECT_STRUCTURE.md              # This file
```

## Key Components

### 1. Controllers (`app/Http/Controllers/`)

**HomeController**
- Homepage with popular categories, latest listings, and cities

**ListingController**
- Create, read, update, delete listings
- Image upload handling
- Mark listings as sold

**CategoryController**
- Display all categories
- Show listings in a category

**CityController**
- Display all cities
- Show listings in a city
- Show listings by city and category

**SearchController**
- Handle search queries with filters
- AJAX endpoints for dependent dropdowns
- Sort options

**DashboardController**
- User dashboard with statistics
- My listings page

**FavoriteController**
- Add/remove favorites
- Display favorites page

### 2. Models (`app/Models/`)

**User**
- Authenticatable user with listings and favorites relationships

**Listing**
- Main marketplace listing model
- Relationships to user, category, location, images
- Query scopes for filtering (published, inCity, inCategory, priceRange, search)

**Category & Subcategory**
- Hierarchical category structure

**Country, State, City, Area**
- Location hierarchy for geographic filtering

**ListingImage**
- Manages multiple images per listing with primary image support

**Favorite**
- User favorites with unique constraint on (user_id, listing_id)

### 3. Routes (`routes/web.php`)

**Public Routes**
- Homepage, search, categories, cities, listing details

**Authentication Routes**
- Register, login, logout (built-in handling)

**Authenticated Routes**
- Create/edit/delete listings
- Dashboard and my listings
- Favorites management

**API Routes**
- AJAX endpoints for dependent dropdowns

### 4. Views (`resources/views/`)

**Layout System**
- `layout.blade.php` - Main layout with navbar, footer, flash messages
- Reusable components (navbar, footer, listing-card)

**Page Views**
- Homepage with hero, categories, listings, cities, CTA
- Search page with filters
- Listing create/edit forms with multi-step sections
- Listing details with image gallery and seller info
- Category and city browsing pages
- User dashboard and my listings
- Authentication pages

### 5. Database

**10 Migration Files**
- Users table with authentication
- Location hierarchy (Countries → States → Cities → Areas)
- Categories and subcategories
- Listings with comprehensive fields
- Listing images with primary image tracking
- Favorites for wishlist functionality

**Indexes**
- Foreign key relationships
- Frequently queried fields (slug, category_id, city_id, status, created_at)

**Constraints**
- Cascade delete for user→listings
- Null on delete for optional relationships

### 6. Validation

**Form Requests**
- `StoreListingRequest` - Create listing validation
- `UpdateListingRequest` - Edit listing validation

**Custom Validation**
- Subcategory belongs to selected category
- State belongs to selected country
- City belongs to selected state
- Area belongs to selected city
- File upload validation for images

### 7. Authorization

**ListingPolicy**
- Users can only edit/delete their own listings
- View and create policies

**Middleware**
- `auth` middleware for protected routes
- `guest` middleware for public routes

## Data Flow

### Creating a Listing

1. User clicks "Post Listing" → `listings.create` route
2. Controller loads countries, categories with relationships
3. View renders form with dependent dropdowns
4. JavaScript populates states/cities/areas via AJAX
5. User submits form to `listings.store`
6. `StoreListingRequest` validates all fields and relationships
7. `ListingController@store` creates listing and processes images
8. Images stored in `storage/app/public/listings/`
9. Redirect to listing detail page with success message

### Searching Listings

1. User submits search form
2. Route to `SearchController@index`
3. Build query with filters (keyword, category, city, price, type)
4. Order by sort option (newest/oldest/price)
5. Paginate results (12 per page)
6. Display with preserved filters in pagination links

### Browsing by Category and City

1. User clicks category or city link
2. Route to appropriate controller and method
3. Query listings with location/category filter
4. Load eager relationships (images, user, city, category)
5. Display listings with pagination

## Security Features

- **CSRF Protection** - All forms include `@csrf` token
- **SQL Injection Prevention** - Eloquent ORM prevents injection
- **XSS Protection** - Blade automatically escapes output with `{{ }}`
- **Authorization** - Policies and middleware prevent unauthorized access
- **Mass Assignment** - `$fillable` arrays prevent overposting
- **Password Hashing** - User passwords hashed with Laravel's Hash
- **File Upload Security** - Validate file type and size before storage
- **Session Security** - Secure session handling with token validation

## Performance Optimizations

- **Eager Loading** - Using `with()` to prevent N+1 queries
- **Database Indexes** - Indexes on frequently queried columns
- **Query Scopes** - Reusable query logic in models
- **Pagination** - Limited result sets instead of loading all
- **Caching** - Can be added via Laravel's cache facade
- **Asset Minification** - Vite handles CSS/JS optimization

## Development Workflow

1. Edit model/migration → run migration
2. Create controller method → add route
3. Create/update view
4. Add validation in Form Request
5. Test with browser and feature tests
6. Deploy to production

## Testing Structure

**Feature Tests** (`tests/Feature/ListingTest.php`)
- User authentication
- Listing CRUD operations
- Authorization checks
- Search and filtering
- Category/city browsing

Run tests with: `php artisan test`

## Configuration Files

- **composer.json** - PHP dependencies (Laravel, Tinker)
- **package.json** - JavaScript dependencies (Alpine.js, Tailwind CSS)
- **vite.config.js** - Frontend build configuration
- **tailwind.config.js** - Tailwind CSS customization
- **postcss.config.js** - CSS processing (Tailwind, AutoPrefix)
- **.env.example** - Environment template
- **.gitignore** - Files to ignore in version control

## File Sizes (Approximate)

| Component | Count | Purpose |
|-----------|-------|---------|
| Models | 11 | Database abstraction |
| Controllers | 8 | Business logic |
| Views | 19 | User interface |
| Migrations | 10 | Database schema |
| Routes | 20+ | URL mapping |
| Tests | 1 file | Quality assurance |

## Adding New Features

### To add a new model:
1. Create model: `php artisan make:model ModelName -m`
2. Write migration
3. Define relationships in models
4. Run migration: `php artisan migrate`

### To add a new page:
1. Create controller method
2. Add route in `routes/web.php`
3. Create view in `resources/views/`
4. Add navigation link in components

### To add a new filter:
1. Add to search query building in controller
2. Add form input in view
3. Add query scope in model if reusable
4. Test with browser

## Best Practices Used

- ✅ RESTful routing conventions
- ✅ Model-View-Controller pattern
- ✅ Eloquent relationships
- ✅ Form Request validation
- ✅ Authorization policies
- ✅ Route model binding
- ✅ Eager loading
- ✅ Database migrations
- ✅ Seeders for demo data
- ✅ Responsive design
- ✅ Clean code structure
- ✅ Security best practices

## Future Extensibility

The project is designed to easily add:
- Payment processing
- Email notifications
- Real-time messaging
- Admin panel
- API endpoints
- Mobile app backend
- Advanced analytics
- Review system
- Recommendation engine

---

For more information, see `README.md` and `INSTALLATION.md`.
