# E-Commerce Application

A simple e-commerce web application built with Laravel and Vue.js. This project lets users browse products, add them to a shopping cart, and place orders. When an order is placed, the customer receives an email confirmation.

## What This App Does

This application has three main features:

1. **Product Catalog** - Browse all available products and view details for individual items
2. **Checkout System** - Add products to cart and place orders
3. **Email Notifications** - Automatic order confirmation emails sent to customers

All product and order data is stored in a MySQL database.

## Tech Stack

- **Backend**: PHP 8.3 + Laravel 12
- **Frontend**: Vue.js 3 with Vite
- **Database**: MySQL 8.0
- **Email**: SendGrid (via SMTP)
- **Styling**: Tailwind CSS
- **Notifications**: Vue3 Toastify
- **Containerization**: Docker (optional)

## Prerequisites

Before you start, make sure you have these installed on your machine:

- PHP 8.3 or higher
- Composer (for PHP dependencies)
- Node.js 20+ and npm (for frontend assets)
- MySQL 8.0 or higher
- Git

### Required PHP Extensions

You'll need these PHP extensions enabled:

- pdo_mysql
- mbstring
- xml
- curl
- zip
- bcmath
- json
- openssl

Check if you have them with: `php -m`

If you're missing the MySQL extension, install it:
```bash
sudo apt-get install php8.3-mysql
```

## Getting Started

### 1. Clone the Repository

```bash
git clone <your-repo-url>
cd test
```

### 2. Install Dependencies

Install PHP dependencies:
```bash
composer install
```

Install JavaScript dependencies:
```bash
npm install
```

### 3. Environment Configuration

Copy the example environment file:
```bash
cp .env.example .env
```

Generate an application key:
```bash
php artisan key:generate
```

### 4. Database Setup

First, make sure MySQL is running on your system.

Create a database called `test`:
```bash
mysql -u root -p
CREATE DATABASE test;
exit;
```

Or if you don't have the MySQL client installed, you can use PHP:
```bash
php -r "try { \$pdo = new PDO('mysql:host=127.0.0.1', 'root', 'your-password'); \$pdo->exec('CREATE DATABASE IF NOT EXISTS test'); echo 'Database created'; } catch (Exception \$e) { echo 'Error: ' . \$e->getMessage(); }"
```

Update your `.env` file with database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test
DB_USERNAME=root
DB_PASSWORD=your-mysql-password
```

Run migrations to create tables:
```bash
php artisan migrate
```

Seed the database with sample products:
```bash
php artisan db:seed --class=ProductSeeder
```

Or do both at once:
```bash
php artisan migrate:fresh --seed
```

### 5. Email Configuration (SendGrid)

This app uses SendGrid to send order confirmation emails.

Sign up for a free SendGrid account at https://signup.sendgrid.com/ (100 emails/day free)

Create an API key:
1. Login to SendGrid Dashboard
2. Go to Settings → API Keys
3. Click "Create API Key"
4. Give it a name and select "Full Access"
5. Copy the API key (you only see it once!)

Verify your sender email:
1. In SendGrid, go to Settings → Sender Authentication
2. Click "Verify a Single Sender"
3. Fill in your details and verify your email

Update your `.env` file:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=SG.your-actual-sendgrid-api-key-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-verified-email@example.com"
MAIL_FROM_NAME="E-Commerce Store"

SENDGRID_API_KEY=SG.your-actual-sendgrid-api-key-here
```

## Running the Application

You need to run two servers - one for Laravel backend and one for Vite frontend.

### Start the Laravel Development Server

In one terminal:
```bash
php artisan serve
```

This starts the backend on http://127.0.0.1:8000

### Start the Vite Development Server

In another terminal:
```bash
npm run dev
```

This starts the frontend asset server on http://localhost:5173

### Access the Application

Open your browser and go to: **http://127.0.0.1:8000**

The Laravel server serves the HTML page, which loads Vue.js assets from the Vite server.

## Testing the Application

### Manual Testing

1. **Browse Products**
   - Open http://127.0.0.1:8000
   - You should see 8 products displayed in a grid
   - Click on any product to view details

2. **Add to Cart**
   - Click "Add to Cart" on any product
   - Check the cart icon in the header - it should show the item count
   - Add multiple products

3. **Place an Order**
   - Click "Checkout" in the navigation
   - Fill in customer details (name, email, address)
   - Review your cart items
   - Click "Place Order"
   - You should see an order confirmation page

4. **Check Email**
   - Check the email address you entered during checkout
   - You should receive an order confirmation email
   - If using SendGrid, you can also check the Activity Feed in the dashboard

5. **Verify Database**
   - Check that the order was saved:
   ```bash
   php artisan tinker
   >>> \App\Models\Order::count()
   >>> \App\Models\Order::with('items.product')->first()
   ```

### Check Logs

If emails aren't sending, check the Laravel logs:
```bash
tail -f storage/logs/laravel.log
```

### API Testing

You can test the API endpoints directly:

Get all products:
```bash
curl http://127.0.0.1:8000/api/products
```

Get a single product:
```bash
curl http://127.0.0.1:8000/api/products/1
```

Place an order:
```bash
curl -X POST http://127.0.0.1:8000/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "customer_address": "123 Main St",
    "items": [
      {"product_id": 1, "quantity": 2},
      {"product_id": 3, "quantity": 1}
    ]
  }'
```

## Docker Setup (Alternative)

If you prefer using Docker instead of installing everything locally:

```bash
docker compose up -d
```

This starts four containers:
- `laravel_app` - PHP-FPM
- `laravel_webserver` - Nginx (http://localhost:8080)
- `laravel_db` - MySQL
- `laravel_node` - Vite dev server

Run migrations inside the container:
```bash
docker compose exec app php artisan migrate:fresh --seed
```

Access the app at http://localhost:8080

## Project Structure

```
.
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── ProductController.php    # Product listing and details
│   │   └── OrderController.php      # Order creation and retrieval
│   ├── Mail/
│   │   └── OrderConfirmation.php    # Order email template
│   └── Models/
│       ├── Product.php               # Product model
│       ├── Order.php                 # Order model
│       └── OrderItem.php             # Order items model
├── database/
│   ├── migrations/                   # Database schema
│   └── seeders/
│       └── ProductSeeder.php         # Sample product data
├── resources/
│   ├── js/
│   │   ├── app.js                    # Vue app entry point
│   │   ├── App.vue                   # Main Vue component
│   │   └── components/
│   │       ├── ProductCatalog.vue    # Product listing page
│   │       ├── ProductDetail.vue     # Single product page
│   │       ├── Checkout.vue          # Checkout page
│   │       └── OrderConfirmation.vue # Order success page
│   └── views/
│       ├── welcome.blade.php         # Main HTML template
│       └── emails/
│           └── order-confirmation.blade.php  # Email template
├── routes/
│   ├── api.php                       # API routes
│   └── web.php                       # Web routes
└── docker-compose.yml                # Docker configuration
```

## Common Issues and Solutions

### Port Already in Use

If port 8000 is busy, Laravel will automatically try 8001, 8002, etc. Just use whatever port it shows.

### Database Connection Failed

- Make sure MySQL is running: `sudo systemctl status mysql`
- Check your `.env` credentials match your MySQL setup
- Try connecting manually: `mysql -u root -p`

### Emails Not Sending

- Double-check your SendGrid API key is correct
- Make sure your sender email is verified in SendGrid
- Check `storage/logs/laravel.log` for error messages
- Verify SendGrid Activity Feed for delivery status

### Vite Assets Not Loading

- Make sure `npm run dev` is running
- Check that port 5173 is not blocked
- Clear browser cache and reload

### Migration Errors

If you get foreign key errors, the migration order might be wrong. Run:
```bash
php artisan migrate:fresh --seed
```

This drops all tables and recreates them in the correct order.

## Features Implemented

- ✅ Product catalog with images, prices, and stock levels
- ✅ Product detail pages
- ✅ Shopping cart with localStorage persistence
- ✅ Checkout form with validation
- ✅ Order placement with stock management
- ✅ Email confirmations via SendGrid
- ✅ Database transactions for data integrity
- ✅ RESTful API endpoints
- ✅ Responsive design with Tailwind CSS
- ✅ Vue Router for client-side navigation
- ✅ Toast notifications for user feedback (Vue3 Toastify)

## What Could Be Added

Some ideas if you want to extend this project:

- User authentication and login
- Order history for customers
- Admin panel to manage products
- Payment gateway integration (Stripe, PayPal)
- Product search and filtering
- Product categories
- Product reviews and ratings
- Wishlist functionality
- Discount codes and promotions
- Inventory alerts when stock is low

## License

This project is open source and available under the MIT License.
