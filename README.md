# CI Store - CodeIgniter 4 E-Commerce Application

A modern, responsive e-commerce application built with CodeIgniter 4, featuring a comprehensive admin panel, cart functionality, and Razorpay payment integration.

## Features

### Backend (Admin Panel)
- ✅ Modern admin dashboard with Bootstrap 5
- ✅ Complete product CRUD operations
- ✅ Multiple image upload support
- ✅ Order management system
- ✅ List and grid view toggles
- ✅ Search and filter functionality
- ✅ Responsive design with anime.js animations
- ✅ SweetAlert2 notifications
- ✅ Secure admin authentication

### API Features
- ✅ RESTful API endpoints for products
- ✅ Cart management API (add, update, delete)
- ✅ Checkout API with Razorpay integration
- ✅ Payment verification
- ✅ Proper error handling and responses

### Frontend Features
- ✅ Particle.js animated login page
- ✅ Interactive cart sidebar
- ✅ Product galleries with carousel
- ✅ Vertical navigation for cart access
- ✅ Real-time cart updates via AJAX
- ✅ Mobile-responsive design

### Payment Integration
- ✅ Razorpay payment gateway integration
- ✅ Secure payment processing
- ✅ Payment verification system
- ✅ Order status management

## Technology Stack

- **Backend**: CodeIgniter 4 (PHP 8.0+)
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5, jQuery, AJAX
- **Animations**: anime.js, particle.js
- **UI Components**: SweetAlert2, List.js
- **Payment**: Razorpay PHP SDK
- **Icons**: Font Awesome 6

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Composer
- Web server (Apache/Nginx) or WAMP/XAMPP

### Setup Instructions

1. **Clone/Extract the project**
   ```bash
   # If using Composer (recommended)
   composer create-project codeigniter4/appstarter shop

   # Or extract the provided ZIP file
   ```

2. **Database Setup**
   ```bash
   # Create database
   mysql -u root -p
   CREATE DATABASE ci_store;

   # Import the database
   mysql -u root -p ci_store < database/ci_store.sql
   ```

3. **Configure Environment**
   ```bash
   # Copy environment file
   cp env .env

   # Edit .env file with your database credentials
   database.default.hostname = localhost
   database.default.database = ci_store
   database.default.username = root
   database.default.password = your_password
   ```

4. **Install Dependencies**
   ```bash
   composer install
   ```

5. **Configure Razorpay**
   - Sign up at [Razorpay Dashboard](https://dashboard.razorpay.com/)
   - Get your API keys from the dashboard
   - Update the keys in `app/Controllers/Api/Checkout.php`
   ```php
   $keyId = 'your_razorpay_key_id';
   $keySecret = 'your_razorpay_key_secret';
   ```

6. **Set Permissions**
   ```bash
   chmod -R 777 public/assets/uploads/
   chmod -R 777 writable/
   ```

7. **Access the Application**
   - Admin Panel: `http://localhost/shop/public/`
   - Login: admin / admin123

## Directory Structure

```
shop/
├── app/
│   ├── Config/
│   │   ├── App.php
│   │   ├── Database.php
│   │   ├── Routes.php
│   │   └── Filters.php
│   ├── Controllers/
│   │   ├── Auth.php
│   │   ├── Admin/
│   │   │   ├── Dashboard.php
│   │   │   ├── Products.php
│   │   │   └── Orders.php
│   │   └── Api/
│   │       ├── Products.php
│   │       ├── Cart.php
│   │       └── Checkout.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── ProductModel.php
│   │   ├── CartModel.php
│   │   ├── OrderModel.php
│   │   └── PaymentModel.php
│   ├── Views/
│   │   ├── layouts/
│   │   │   └── main.php
│   │   ├── auth/
│   │   │   └── login.php
│   │   └── admin/
│   │       ├── dashboard.php
│   │       ├── products/
│   │       └── orders/
│   └── Filters/
│       └── AuthFilter.php
├── public/
│   └── assets/
│       ├── uploads/
│       ├── css/
│       └── js/
├── database/
│   └── ci_store.sql
└── docs/
    ├── README.md
    ├── API_Documentation.md
    └── Razorpay_Setup.md
```

## API Endpoints

### Products API
- `GET /api/products` - Get all products
- `GET /api/products/{id}` - Get product by ID
- `POST /api/products` - Create new product
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product

### Cart API
- `GET /api/cart?user_id=1` - Get cart items
- `POST /api/cart/add` - Add item to cart
- `PUT /api/cart/update/{id}` - Update cart item
- `DELETE /api/cart/remove/{id}` - Remove cart item

### Checkout API
- `POST /api/checkout` - Process checkout
- `POST /api/payment/verify` - Verify payment

## Database Schema

The application uses 7 main tables:
- `users` - Admin and customer accounts
- `products` - Product information
- `product_images` - Product image paths
- `cart` - Shopping cart items
- `orders` - Order information
- `order_items` - Individual order items
- `payments` - Payment transaction records

## Features in Detail

### Admin Dashboard
- Real-time statistics display
- Recent orders overview
- Quick action buttons
- Responsive card layout with animations

### Product Management
- CRUD operations with validation
- Multiple image upload support
- List/Grid view toggle
- Search and filter functionality
- Modal product preview
- Drag-and-drop file uploads

### Order Management
- Comprehensive order listing
- Detailed order view
- Status management
- Invoice generation
- Refund processing

### Cart System
- Persistent cart storage
- Real-time updates
- Sidebar cart display
- Quantity management
- Total calculation

### Payment Integration
- Razorpay payment gateway
- Secure transaction processing
- Payment status tracking
- Order completion workflow

## Security Features

- CSRF protection
- SQL injection prevention
- XSS protection
- Input validation and sanitization
- Secure authentication system

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 11+
- Edge 79+
- Mobile browsers

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions:
- Create an issue in the repository
- Check the documentation files
- Review the API documentation

## Version History

- **v1.0.0** - Initial release with full e-commerce functionality
  - Admin panel with product management
  - Cart system with AJAX updates
  - Razorpay payment integration
  - Responsive design with animations
