# SmartShopPH - Entity Relationship Diagram (ERD)

This document provides a comprehensive overview of the SmartShopPH database schema, showing all entities, their attributes, and relationships.

## Database Overview

SmartShopPH uses a normalized relational database design with the following main entities:

- **User Management**: Users, UserProfiles, Roles, Permissions
- **Product Catalog**: Categories, Products
- **Shopping Cart**: CartItems
- **Order Management**: Orders, OrderItems, OrderStatusHistory
- **Access Control**: Role and Permission Management

## Entity Relationship Diagram

```mermaid
erDiagram
    %% User Management
    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    user_profiles {
        bigint id PK
        bigint user_id FK
        string first_name
        string last_name
        string phone
        text address
        string city
        string state
        string zip
        string country
        timestamp created_at
        timestamp updated_at
    }

    roles {
        bigint id PK
        string name UK
        string guard_name
        timestamp created_at
        timestamp updated_at
    }

    permissions {
        bigint id PK
        string name UK
        string guard_name
        timestamp created_at
        timestamp updated_at
    }

    role_has_permissions {
        bigint permission_id FK
        bigint role_id FK
    }

    model_has_roles {
        bigint role_id FK
        string model_type
        bigint model_id
    }

    model_has_permissions {
        bigint permission_id FK
        string model_type
        bigint model_id
    }

    %% Product Catalog
    categories {
        bigint id PK
        string name
        string slug UK
        text description
        string image
        boolean is_active
        bigint parent_id FK
        timestamp created_at
        timestamp updated_at
    }

    products {
        bigint id PK
        string name
        string slug UK
        text description
        decimal price
        integer stock
        string image
        json images
        bigint category_id FK
        boolean is_active
        boolean is_featured
        integer views
        decimal weight
        string sku UK
        timestamp created_at
        timestamp updated_at
    }

    %% Shopping Cart
    cart_items {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        integer quantity
        timestamp created_at
        timestamp updated_at
    }

    %% Order Management
    orders {
        bigint id PK
        string order_number UK
        bigint user_id FK
        decimal subtotal
        decimal tax
        decimal shipping
        decimal total
        string status
        string payment_status
        string payment_method
        string payment_id
        json shipping_address
        text notes
        timestamp created_at
        timestamp updated_at
    }

    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name
        decimal product_price
        integer quantity
        decimal subtotal
        timestamp created_at
        timestamp updated_at
    }

    order_status_histories {
        bigint id PK
        bigint order_id FK
        string status
        text notes
        bigint changed_by FK
        timestamp created_at
        timestamp updated_at
    }

    %% Relationships
    users ||--o{ user_profiles : "has"
    users ||--o{ cart_items : "has"
    users ||--o{ orders : "places"
    users ||--o{ model_has_roles : "has"
    users ||--o{ model_has_permissions : "has"

    categories ||--o{ categories : "parent"
    categories ||--o{ products : "contains"
    products ||--o{ cart_items : "in"
    products ||--o{ order_items : "included in"

    orders ||--o{ order_items : "contains"
    orders ||--o{ order_status_histories : "has history of"
    users ||--o{ order_status_histories : "changed by"

    roles ||--o{ role_has_permissions : "has"
    permissions ||--o{ role_has_permissions : "grants"
    roles ||--o{ model_has_roles : "assigned to"
    permissions ||--o{ model_has_permissions : "granted to"
```

## Detailed Entity Descriptions

### 1. User Management

#### users
Central authentication table for all users (customers and admins).

**Attributes:**
- `id` - Primary key, auto-incrementing
- `name` - User's full name
- `email` - Unique email address for login
- `email_verified_at` - Email verification timestamp
- `password` - Hashed password
- `remember_token` - For "remember me" functionality
- `created_at`, `updated_at` - Timestamps

**Relationships:**
- One-to-One with `user_profiles`
- One-to-Many with `cart_items`, `orders`
- Many-to-Many with `roles` (through `model_has_roles`)
- Many-to-Many with `permissions` (through `model_has_permissions`)

#### user_profiles
Extended user information for shipping and billing.

**Attributes:**
- `id` - Primary key
- `user_id` - Foreign key to users
- `first_name`, `last_name` - Personal names
- `phone` - Contact phone number
- `address` - Street address
- `city`, `state`, `zip`, `country` - Location details

#### roles
User roles for access control (Admin, Customer, etc.).

**Attributes:**
- `id` - Primary key
- `name` - Unique role name
- `guard_name` - Authentication guard

#### permissions
Individual permissions that can be assigned to roles.

**Attributes:**
- `id` - Primary key
- `name` - Unique permission name
- `guard_name` - Authentication guard

#### role_has_permissions
Junction table for role-permission relationships.

**Attributes:**
- `permission_id` - Foreign key to permissions
- `role_id` - Foreign key to roles

#### model_has_roles
Junction table for user-role assignments.

**Attributes:**
- `role_id` - Foreign key to roles
- `model_type` - Class name of the model (e.g., 'App\Models\User')
- `model_id` - ID of the user

#### model_has_permissions
Junction table for direct user-permission assignments.

**Attributes:**
- `permission_id` - Foreign key to permissions
- `model_type` - Class name of the model
- `model_id` - ID of the user

### 2. Product Catalog

#### categories
Product categories with hierarchical support.

**Attributes:**
- `id` - Primary key
- `name` - Category name
- `slug` - URL-friendly unique identifier
- `description` - Category description
- `image` - Category image path
- `is_active` - Whether category is active
- `parent_id` - Self-referencing for hierarchy

**Relationships:**
- Self-referencing one-to-many (parent-child categories)
- One-to-Many with `products`

#### products
Product catalog with detailed information.

**Attributes:**
- `id` - Primary key
- `name` - Product name
- `slug` - URL-friendly unique identifier
- `description` - Product description
- `price` - Product price (decimal)
- `stock` - Available quantity
- `image` - Main product image
- `images` - JSON array of additional images
- `category_id` - Foreign key to categories
- `is_active` - Whether product is available
- `is_featured` - Whether featured on homepage
- `views` - Number of product views
- `weight` - Product weight for shipping
- `sku` - Stock Keeping Unit (unique)

**Relationships:**
- Many-to-One with `categories`
- One-to-Many with `cart_items`, `order_items`

### 3. Shopping Cart

#### cart_items
Shopping cart persistence for logged-in users.

**Attributes:**
- `id` - Primary key
- `user_id` - Foreign key to users
- `product_id` - Foreign key to products
- `quantity` - Number of items

**Relationships:**
- Many-to-One with `users`
- Many-to-One with `products`

### 4. Order Management

#### orders
Customer orders with payment and shipping information.

**Attributes:**
- `id` - Primary key
- `order_number` - Unique order identifier
- `user_id` - Foreign key to users
- `subtotal` - Order subtotal before tax/shipping
- `tax` - Tax amount
- `shipping` - Shipping cost
- `total` - Final total amount
- `status` - Order status (pending, processing, completed, cancelled)
- `payment_status` - Payment status (pending, paid, failed, refunded)
- `payment_method` - Method used (paypal, cash_on_delivery)
- `payment_id` - External payment reference
- `shipping_address` - JSON shipping address
- `notes` - Order notes

**Relationships:**
- Many-to-One with `users`
- One-to-Many with `order_items`, `order_status_histories`

#### order_items
Individual items within orders.

**Attributes:**
- `id` - Primary key
- `order_id` - Foreign key to orders
- `product_id` - Foreign key to products
- `product_name` - Snapshot of product name at time of order
- `product_price` - Snapshot of product price at time of order
- `quantity` - Quantity ordered
- `subtotal` - Line item total

**Relationships:**
- Many-to-One with `orders`
- Many-to-One with `products`

#### order_status_histories
Audit trail for order status changes.

**Attributes:**
- `id` - Primary key
- `order_id` - Foreign key to orders
- `status` - Status value
- `notes` - Optional notes about the change
- `changed_by` - Foreign key to user who made the change

**Relationships:**
- Many-to-One with `orders`
- Many-to-One with `users`

## Database Relationships Summary

### One-to-Many Relationships
- `users` → `user_profiles`
- `users` → `cart_items`
- `users` → `orders`
- `categories` → `products`
- `products` → `cart_items`
- `products` → `order_items`
- `orders` → `order_items`
- `orders` → `order_status_histories`
- `categories` → `categories` (self-referencing for hierarchy)

### Many-to-Many Relationships
- `users` ↔ `roles` (through `model_has_roles`)
- `users` ↔ `permissions` (through `model_has_permissions`)
- `roles` ↔ `permissions` (through `role_has_permissions`)

### One-to-One Relationships
- `users` ↔ `user_profiles`

## Database Indexes

### Primary Indexes
- All primary keys (id) are automatically indexed

### Unique Indexes
- `users.email`
- `products.slug`
- `products.sku`
- `categories.slug`
- `orders.order_number`

### Foreign Key Indexes
- `user_profiles.user_id`
- `cart_items.user_id`
- `cart_items.product_id`
- `orders.user_id`
- `order_items.order_id`
- `order_items.product_id`
- `products.category_id`
- All foreign key columns are indexed for performance

### Additional Performance Indexes
- `products.is_active` - For filtering active products
- `products.category_id` - For category-based queries
- `orders.user_id` - For user order history
- `orders.status` - For order filtering
- `orders.created_at` - For date-based queries
- `cart_items.user_id` - For cart retrieval

## Data Integrity Rules

### Referential Integrity
- All foreign keys enforce referential integrity
- Cascade delete enabled for dependent records
- Foreign key constraints prevent orphaned records

### Business Rules
1. **User Email**: Must be unique across all users
2. **Product SKU**: Must be unique if provided
3. **Order Number**: Must be unique across all orders
4. **Category Slug**: Must be unique and URL-friendly
5. **Product Price**: Must be positive (>= 0)
6. **Stock Quantity**: Must be non-negative (>= 0)
7. **Order Items**: Cannot exceed available product stock
8. **Payment Status**: Must be one of: pending, paid, failed, refunded
9. **Order Status**: Must be one of: pending, processing, completed, cancelled, refunded

## Database Triggers and Constraints

### Automatic Fields
- `created_at` and `updated_at` timestamps auto-managed by Laravel
- Order numbers generated automatically
- Product slugs generated from names

### Validation Constraints
- Email format validation
- Positive price validation
- Non-negative stock validation
- Enum constraints for status fields
- JSON structure validation for complex fields

### Audit Trail
- `order_status_histories` table tracks all status changes
- User ID recorded for accountability
- Timestamp tracking for all changes

## Migration History

The database uses Laravel migrations for version control:

1. **2024_01_01_000001_create_categories_table.php**
2. **2024_01_01_000002_create_products_table.php**
3. **2024_01_01_000003_create_orders_table.php**
4. **2024_01_01_000004_create_order_items_table.php**
5. **2024_01_01_000005_create_cart_items_table.php**
6. **2024_01_01_000006_create_user_profiles_table.php**
7. **2025_12_07_083024_create_permission_tables.php**

## Performance Considerations

### Query Optimization
- Eager loading relationships to prevent N+1 queries
- Database indexes on frequently queried columns
- Pagination for large result sets
- Caching for frequently accessed data

### Scalability
- Normalized design prevents data redundancy
- Efficient foreign key relationships
- Proper indexing strategy
- Connection pooling support

### Monitoring
- Slow query logging enabled
- Database performance monitoring
- Regular index maintenance
- Query execution plan analysis

## Security Considerations

### Data Protection
- Passwords hashed using bcrypt
- Sensitive data encryption at rest
- SQL injection prevention through Eloquent ORM
- XSS protection through input sanitization

### Access Control
- Role-based access control implementation
- Permission-based feature access
- Admin-only table restrictions
- API authentication and authorization

### Audit Logging
- All user actions logged
- Order status change tracking
- Payment transaction logging
- Admin action monitoring

---

**Last Updated**: December 2025
**Version**: 1.0
**Database Engine**: MySQL 8.0+ / PostgreSQL 13+
**Laravel Version**: 12.x