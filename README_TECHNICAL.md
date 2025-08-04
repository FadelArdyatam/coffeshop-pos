# COFFEE SHOP MANAGEMENT SYSTEM - TECHNICAL DOCUMENTATION

## **PROJECT OVERVIEW**

A comprehensive web-based management system for coffee shops built with Laravel 10, featuring real-time analytics, order management, and a modern orange-themed UI.

## **TECHNOLOGY STACK**

### **Backend**
- **Framework**: Laravel 10.x
- **Language**: PHP 8.1+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Fortify
- **API**: RESTful API with Sanctum

### **Frontend**
- **Framework**: Bootstrap 5.3
- **Charts**: Chart.js 4.x
- **Icons**: Font Awesome 6.x
- **Build Tool**: Vite 5.x
- **CSS**: Custom CSS with CSS Variables

### **Development Tools**
- **Version Control**: Git
- **Package Manager**: Composer (PHP), NPM (Node.js)
- **IDE**: VS Code (Recommended)
- **Database Client**: MySQL Workbench / phpMyAdmin

## **INSTALLATION GUIDE**

### **Prerequisites**
```bash
# System Requirements
- PHP >= 8.1
- MySQL >= 8.0
- Node.js >= 16.0
- Composer >= 2.0
- Git
```

### **Step-by-Step Installation**

#### **1. Clone Repository**
```bash
git clone https://github.com/your-username/laravel-coffeshop.git
cd laravel-coffeshop
```

#### **2. Install Dependencies**
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

#### **3. Environment Setup**
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffeshop_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

#### **4. Database Setup**
```bash
# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Clear cache
php artisan config:clear
php artisan cache:clear
```

#### **5. Build Assets**
```bash
# Development
npm run dev

# Production
npm run build
```

#### **6. Start Development Server**
```bash
php artisan serve
```

Access the application at: `http://localhost:8000`

## **PROJECT STRUCTURE**

```
laravel-coffeshop/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── OrderController.php      # Order management
│   │   │   ├── ProductController.php    # Product management
│   │   │   ├── CategoryController.php   # Category management
│   │   │   ├── UserController.php       # User management
│   │   │   └── DashboardController.php  # Dashboard analytics
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   │   ├── Order.php                    # Order model
│   │   ├── Product.php                  # Product model
│   │   ├── Category.php                 # Category model
│   │   ├── User.php                     # User model
│   │   └── OrderItem.php                # Order item model
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── create_orders_table.php
│   │   ├── create_products_table.php
│   │   ├── create_categories_table.php
│   │   └── create_users_table.php
│   └── seeders/
│       ├── OrderSeeder.php
│       ├── ProductSeeder.php
│       └── UserSeeder.php
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   ├── header.blade.php         # Navigation header
│   │   │   ├── sidebar.blade.php        # Sidebar menu
│   │   │   └── footer.blade.php         # Footer
│   │   ├── pages/
│   │   │   ├── dashboard.blade.php      # Main dashboard
│   │   │   ├── order/
│   │   │   │   ├── index.blade.php      # Order list
│   │   │   │   ├── create.blade.php     # Create order
│   │   │   │   ├── edit.blade.php       # Edit order
│   │   │   │   └── show.blade.php       # Order details
│   │   │   └── auth/
│   │   │       └── login.blade.php      # Login page
│   │   └── layouts/
│   │       └── app.blade.php            # Main layout
│   ├── css/
│   │   └── app.css                      # Custom styles
│   └── js/
├── routes/
│   ├── web.php                          # Web routes
│   └── api.php                          # API routes
├── public/
│   ├── build/                           # Compiled assets
│   ├── css/
│   ├── js/
│   └── images/
├── config/
├── storage/
└── tests/
```

## **KEY FEATURES IMPLEMENTATION**

### **1. Dashboard Analytics**

#### **Revenue Chart**
```javascript
// Chart.js Implementation
const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: ['Jan 1', 'Jan 2', 'Jan 3', 'Jan 4', 'Jan 5', 'Jan 6', 'Jan 7'],
        datasets: [{
            label: 'Revenue',
            data: [1500000, 2200000, 1800000, 2500000, 3000000, 2800000, 3200000],
            borderColor: '#ff6b35',
            backgroundColor: 'rgba(255, 107, 53, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
```

#### **Statistics Cards**
```php
// Dashboard Controller
public function index()
{
    $data = [
        'totalOrders' => Order::count(),
        'totalRevenue' => Order::sum('payment_amount'),
        'totalCustomers' => Order::distinct('id_kasir')->count(),
        'todayOrders' => Order::whereDate('transaction_time', today())->count()
    ];
    
    return view('pages.dashboard', $data);
}
```

### **2. Order Management**

#### **Order Controller**
```php
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $orders = Order::query();
        
        if ($search) {
            $orders->where(function($query) use ($search) {
                $query->where('payment_method', 'like', "%{$search}%")
                      ->orWhere('nama_kasir', 'like', "%{$search}%")
                      ->orWhere('order_type', 'like', "%{$search}%");
            });
        }
        
        $orders = $orders->orderBy('transaction_time', 'desc')->paginate(5);
        
        return view('pages.order.index', compact('orders'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'payment_amount' => 'required|numeric',
            'sub_total' => 'required|numeric',
            'tax' => 'required|numeric',
            'discount' => 'required|numeric',
            'service_charge' => 'required|numeric',
            'total' => 'required|numeric',
            'payment_method' => 'required|string',
            'total_item' => 'required|integer',
            'id_kasir' => 'required|integer',
            'nama_kasir' => 'required|string',
            'transaction_time' => 'required|date',
            'order_type' => 'required|string',
        ]);
        
        Order::create($request->all());
        
        return redirect()->route('order.index')
                        ->with('success', 'Order berhasil dibuat!');
    }
}
```

### **3. Orange Theme Implementation**

#### **CSS Variables**
```css
:root {
    --primary-color: #ff6b35;
    --primary-light: #ff8c42;
    --primary-dark: #e55a2b;
    --secondary-color: #ffa726;
    --accent-color: #ffb74d;
}
```

#### **Component Styling**
```css
/* Header & Navigation */
.navbar-bg {
    background-color: var(--primary-color) !important;
}

.main-navbar {
    background-color: var(--primary-color) !important;
}

/* Sidebar */
.sidebar-brand {
    background-color: var(--primary-color) !important;
}

.sidebar-menu .menu-header {
    background-color: var(--primary-color) !important;
    color: white !important;
}

/* Buttons */
.btn-primary {
    background-color: var(--primary-color) !important;
    border-color: var(--primary-color) !important;
}

.btn-primary:hover {
    background-color: var(--primary-dark) !important;
    border-color: var(--primary-dark) !important;
}
```

## **DATABASE SCHEMA**

### **Orders Table**
```sql
CREATE TABLE orders (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    payment_amount DECIMAL(10,2) NOT NULL,
    sub_total DECIMAL(10,2) NOT NULL,
    tax DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) NOT NULL,
    service_charge DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    total_item INT NOT NULL,
    id_kasir INT NOT NULL,
    nama_kasir VARCHAR(100) NOT NULL,
    transaction_time DATETIME NOT NULL,
    order_type VARCHAR(50) NOT NULL,
    id_reservasi BIGINT NULL,
    is_sync TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_transaction_time (transaction_time),
    INDEX idx_payment_method (payment_method),
    INDEX idx_order_type (order_type),
    INDEX idx_kasir (nama_kasir)
);
```

### **Products Table**
```sql
CREATE TABLE products (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    category_id BIGINT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_name (name)
);
```

## **API ENDPOINTS**

### **Order Management**
```php
// Web Routes
Route::resource('order', OrderController::class);

// API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/saveOrder', [OrderController::class, 'saveOrder']);
    Route::get('/getOrderDetail', [OrderController::class, 'getOrderDetail']);
});
```

### **Available Endpoints**
- `GET /order` - List all orders
- `GET /order/create` - Show create form
- `POST /order` - Store new order
- `GET /order/{id}` - Show order details
- `GET /order/{id}/edit` - Show edit form
- `PUT /order/{id}` - Update order
- `DELETE /order/{id}` - Delete order

## **SECURITY FEATURES**

### **Authentication**
- Laravel Fortify for authentication
- CSRF protection on all forms
- Password hashing with bcrypt
- Session management

### **Authorization**
- Role-based access control
- Middleware protection
- Route guards

### **Data Validation**
```php
// Request Validation
public function store(Request $request)
{
    $request->validate([
        'payment_amount' => 'required|numeric|min:0',
        'sub_total' => 'required|numeric|min:0',
        'tax' => 'required|numeric|min:0',
        'discount' => 'required|numeric|min:0',
        'service_charge' => 'required|numeric|min:0',
        'total' => 'required|numeric|min:0',
        'payment_method' => 'required|string|in:cash,card,qris,transfer',
        'total_item' => 'required|integer|min:1',
        'id_kasir' => 'required|integer|min:1',
        'nama_kasir' => 'required|string|max:100',
        'transaction_time' => 'required|date',
        'order_type' => 'required|string|in:dine_in,take_away,delivery',
    ]);
}
```

## **PERFORMANCE OPTIMIZATION**

### **Database Optimization**
- Indexed columns for search queries
- Eager loading for relationships
- Query optimization with Eloquent

### **Frontend Optimization**
- Minified CSS and JavaScript
- Image compression
- Lazy loading for charts
- CDN for static assets

### **Caching Strategy**
```php
// Cache frequently accessed data
$totalRevenue = Cache::remember('total_revenue', 3600, function () {
    return Order::sum('payment_amount');
});

$todayOrders = Cache::remember('today_orders', 300, function () {
    return Order::whereDate('transaction_time', today())->count();
});
```

## **TESTING**

### **Unit Tests**
```php
// OrderController Test
class OrderControllerTest extends TestCase
{
    public function test_can_create_order()
    {
        $orderData = [
            'payment_amount' => 50000,
            'sub_total' => 45000,
            'tax' => 2500,
            'discount' => 0,
            'service_charge' => 2500,
            'total' => 50000,
            'payment_method' => 'cash',
            'total_item' => 2,
            'id_kasir' => 1,
            'nama_kasir' => 'John Doe',
            'transaction_time' => now(),
            'order_type' => 'dine_in'
        ];
        
        $response = $this->post('/order', $orderData);
        
        $response->assertRedirect('/order');
        $this->assertDatabaseHas('orders', $orderData);
    }
}
```

### **Feature Tests**
```php
// Dashboard Test
class DashboardTest extends TestCase
{
    public function test_dashboard_loads_with_data()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertViewHas('totalOrders');
        $response->assertViewHas('totalRevenue');
    }
}
```

## **DEPLOYMENT**

### **Production Environment**
```bash
# Set production environment
APP_ENV=production
APP_DEBUG=false

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets for production
npm run build

# Set proper permissions
chmod -R 755 storage bootstrap/cache
```

### **Server Requirements**
- **Web Server**: Apache 2.4+ / Nginx 1.18+
- **PHP**: 8.1+ with extensions
- **MySQL**: 8.0+
- **SSL Certificate**: Required
- **Memory**: Minimum 512MB RAM

### **Environment Variables**
```env
APP_NAME="Coffee Shop Management"
APP_ENV=production
APP_KEY=base64:your-key-here
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffeshop_prod
DB_USERNAME=prod_user
DB_PASSWORD=secure_password

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

## **MAINTENANCE**

### **Regular Tasks**
- Database backups (daily)
- Log rotation (weekly)
- Security updates (monthly)
- Performance monitoring (continuous)

### **Monitoring**
- Application performance monitoring
- Error tracking and logging
- Database query optimization
- Server resource monitoring

## **TROUBLESHOOTING**

### **Common Issues**

#### **Chart Not Loading**
```javascript
// Check if Chart.js is loaded
if (typeof Chart === 'undefined') {
    console.error('Chart.js not loaded');
}

// Check canvas element
const canvas = document.getElementById('revenueChart');
if (!canvas) {
    console.error('Canvas element not found');
}
```

#### **Database Connection Issues**
```bash
# Check database connection
php artisan tinker
DB::connection()->getPdo();

# Clear cache
php artisan config:clear
php artisan cache:clear
```

#### **Asset Loading Issues**
```bash
# Rebuild assets
npm run build

# Clear browser cache
# Check file permissions
chmod -R 755 public/build
```

## **CONTRIBUTING**

### **Development Workflow**
1. Fork the repository
2. Create feature branch
3. Make changes
4. Write tests
5. Submit pull request

### **Coding Standards**
- PSR-12 for PHP
- ESLint for JavaScript
- Prettier for code formatting
- Follow Laravel conventions

## **LICENSE**

This project is licensed under the MIT License - see the LICENSE file for details.

## **SUPPORT**

For support and questions:
- Create an issue on GitHub
- Contact: your-email@example.com
- Documentation: [Wiki Link]

---

**Last Updated**: January 2025
**Version**: 1.0.0
**Status**: Production Ready 