### HEAD
 🚀 Features

### Core E-commerce Functionality
- **Product Management** - Complete CRUD operations with categories, images, and inventory
- **Shopping Cart** - Add/remove items, quantity management, cart persistence
- **Order Processing** - Complete order lifecycle with status tracking
- **Payment Integration** - PayPal Sandbox and Cash on Delivery options
- **User Management** - Registration, login, profile management, role-based access
- **Search & Filtering** - Advanced product search with category and price filtering
- **Admin Dashboard** - Comprehensive admin panel with analytics and statistics

### Technical Features
- **Image Upload & Processing** - Automatic image resizing, optimization, and thumbnail generation
- **Form Validation** - Comprehensive validation with custom request classes
- **API Integration** - RESTful APIs for mobile app integration
- **Email Notifications** - Automated order confirmations and status updates
- **Security Features** - CSRF protection, XSS prevention, input sanitization
- **Responsive Design** - Mobile-first responsive interface

### System Integration
- **Third-party APIs** - PayPal payment gateway integration
- **Laravel Packages** - Image Intervention, Laravel Cashier, Spatie Permissions
- **External Services** - Email notifications, image optimization, payment processing

## 📋 Requirements

- **PHP**: 8.2 or higher
- **Composer**: 2.x
- **Node.js**: 18.x or higher
- **Database**: MySQL 8.0+ or PostgreSQL 13+
- **Web Server**: Apache 2.4+ or Nginx 1.18+

## 🛠️ Installation

### Quick Setup


1. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure your database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce_db
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

5. **Create storage link**
   ```bash
   php artisan storage:link
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```
Admin password
email:admin@emfshop.com
password:password
=======
# ecommerce
>>>>>>> 1bd86b8c8c171404f8f4f0c533d737ac11db92f1
