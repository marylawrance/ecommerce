# SmartShopPH Deployment Guide

This guide provides comprehensive instructions for deploying the SmartShopPH Laravel e-commerce platform to various hosting environments.

## Table of Contents

1. [Pre-Deployment Checklist](#pre-deployment-checklist)
2. [System Requirements](#system-requirements)
3. [Database Setup](#database-setup)
4. [Deployment Methods](#deployment-methods)
   - [Manual Deployment](#manual-deployment)
   - [Automated Deployment](#automated-deployment)
   - [Hostinger Deployment](#hostinger-deployment)
   - [DigitalOcean Deployment](#digitalocean-deployment)
   - [Laravel Forge Deployment](#laravel-forge-deployment)
5. [Environment Configuration](#environment-configuration)
6. [SSL Certificate Setup](#ssl-certificate-setup)
7. [Payment Gateway Configuration](#payment-gateway-configuration)
8. [Post-Deployment Tasks](#post-deployment-tasks)
9. [Monitoring & Maintenance](#monitoring--maintenance)
10. [Troubleshooting](#troubleshooting)

## Pre-Deployment Checklist

- [ ] All features tested in development environment
- [ ] Database migrations tested
- [ ] Payment gateway sandbox tested
- [ ] Email notifications configured
- [ ] File permissions set correctly
- [ ] SSL certificate ready
- [ ] Domain DNS configured
- [ ] Backup strategy implemented
- [ ] Monitoring tools configured

## System Requirements

### Server Requirements

- **PHP**: 8.2 or higher
- **Composer**: 2.x
- **Node.js**: 18.x or higher (for frontend assets)
- **Database**: MySQL 8.0+ or PostgreSQL 13+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Memory**: Minimum 2GB RAM (4GB recommended)
- **Storage**: Minimum 20GB SSD
- **SSL**: Valid SSL certificate

### PHP Extensions Required

```
- BCMath PHP Extension
- Ctype PHP Extension
- cURL PHP Extension
- DOM PHP Extension
- Fileinfo PHP Extension
- JSON PHP Extension
- Mbstring PHP Extension
- OpenSSL PHP Extension
- PCRE PHP Extension
- PDO PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- GD PHP Extension
- Imagick PHP Extension (for image processing)
```

## Database Setup

### MySQL Configuration

```sql
-- Create database
CREATE DATABASE ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user
CREATE USER 'ecommerce_user'@'localhost' IDENTIFIED BY 'secure_password_here';

-- Grant permissions
GRANT ALL PRIVILEGES ON ecommerce_db.* TO 'ecommerce_user'@'localhost';
FLUSH PRIVILEGES;
```

### PostgreSQL Configuration

```sql
-- Create database
CREATE DATABASE ecommerce_db WITH ENCODING 'UTF8';

-- Create user
CREATE USER ecommerce_user WITH PASSWORD 'secure_password_here';

-- Grant permissions
GRANT ALL PRIVILEGES ON DATABASE ecommerce_db TO ecommerce_user;
```

## Deployment Methods

### Manual Deployment

1. **Upload Files**
   ```bash
   # Upload all project files to your server
   scp -r ./ smartsph_user@your-server:/var/www/smartsph/
   ```

2. **Install Dependencies**
   ```bash
   cd /var/www/smartsph
   composer install --optimize-autoloader --no-dev
   npm ci && npm run build
   ```

3. **Configure Environment**
   ```bash
   cp .env.production .env
   php artisan key:generate
   ```

4. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/smartsph
   sudo chmod -R 755 /var/www/smartsph
   sudo chmod -R 775 /var/www/smartsph/storage
   sudo chmod -R 775 /var/www/smartsph/bootstrap/cache
   ```

5. **Database Setup**
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

6. **Optimize for Production**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan optimize
   ```

### Automated Deployment

Use the provided deployment script:

```bash
# Make script executable
chmod +x deploy.sh

# Run deployment
./deploy.sh
```

### Hostinger Deployment

1. **Prepare Files**
   - Compress project files into a ZIP archive
   - Exclude `node_modules`, `.git`, and development files

2. **Upload via File Manager**
   - Login to Hostinger control panel
   - Navigate to File Manager
   - Upload and extract to `public_html/`

3. **Database Setup**
   - Create MySQL database via hPanel
   - Import database using phpMyAdmin

4. **Environment Configuration**
   - Edit `.env` file with Hostinger-specific settings
   - Update database credentials

5. **Set File Permissions**
   - Set `storage/` and `bootstrap/cache/` to 755

### DigitalOcean Deployment

1. **Create Droplet**
   ```bash
   # Using doctl CLI
   doctl compute droplet create smartsph \
     --image ubuntu-22-04-x64 \
     --size s-2vcpu-2gb \
     --region nyc1 \
     --ssh-keys your_ssh_key_id
   ```

2. **Server Setup**
   ```bash
   # Connect to server
   ssh root@your_droplet_ip

   # Update system
   apt update && apt upgrade -y

   # Install required packages
   apt install -y nginx mysql-server php8.2-fpm php8.2-cli \
     php8.2-mysql php8.2-xml php8.2-curl php8.2-zip \
     php8.2-mbstring php8.2-bcmath php8.2-gd \
     php8.2-imagick composer nodejs npm
   ```

3. **Deploy Application**
   - Use the automated deployment script
   - Configure Nginx using provided configuration

### Laravel Forge Deployment

1. **Create Site**
   - Login to Laravel Forge
   - Create new site with your domain

2. **Configure Database**
   - Create MySQL database
   - Add database user with permissions

3. **Deploy via Git**
   - Connect your Git repository
   - Configure deployment script

4. **Environment Variables**
   - Add all required environment variables
   - Generate application key

## Environment Configuration

### Required Environment Variables

```env
# Application
APP_NAME="SmartShopPH"
APP_ENV=production
APP_KEY=base64:generated_key_here
APP_DEBUG=false
APP_URL=https://yoursmartsph.com

# Database
DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=your_db_username
DB_PASSWORD=your_secure_password

# Mail
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email_username
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yoursmartsph.com
MAIL_FROM_NAME="${APP_NAME}"

# Payment Gateways
PAYPAL_CLIENT_ID=your_paypal_client_id
PAYPAL_CLIENT_SECRET=your_paypal_client_secret
PAYPAL_MODE=sandbox # Change to 'live' for production

STRIPE_KEY=pk_live_your_stripe_publishable_key
STRIPE_SECRET=sk_live_your_stripe_secret_key
```

## SSL Certificate Setup

### Using Let's Encrypt (Recommended)

1. **Install Certbot**
   ```bash
   # Ubuntu/Debian
   apt install certbot python3-certbot-nginx
   
   # CentOS/RHEL
   yum install certbot python3-certbot-nginx
   ```

2. **Obtain Certificate**
   ```bash
   # Nginx
   certbot --nginx -d yoursmartsph.com -d www.yoursmartsph.com
   
   # Apache
   certbot --apache -d yoursmartsph.com -d www.yoursmartsph.com
   ```

3. **Auto-renewal**
   ```bash
   # Test renewal
   certbot renew --dry-run
   
   # Add to crontab
   crontab -e
   # Add: 0 12 * * * /usr/bin/certbot renew --quiet
   ```

### Commercial SSL Certificate

1. Purchase SSL certificate from trusted CA
2. Generate CSR (Certificate Signing Request)
3. Submit CSR to certificate authority
4. Install provided certificate files
5. Configure web server with certificate paths

## Payment Gateway Configuration

### PayPal Setup

1. **Sandbox Environment**
   - Create PayPal Developer account
   - Create sandbox application
   - Obtain Client ID and Secret
   - Test integration

2. **Live Environment**
   - Submit application for approval
   - Complete business verification
   - Switch to live credentials
   - Update `PAYPAL_MODE` to 'live'

### Stripe Setup

1. **Account Setup**
   - Create Stripe account
   - Complete business verification
   - Obtain API keys from dashboard

2. **Webhook Configuration**
   - Set up webhook endpoints
   - Configure event types
   - Add webhook secret to environment

## Post-Deployment Tasks

### Security Hardening

1. **File Permissions**
   ```bash
   find /var/www/smartsph -type f -exec chmod 644 {} \;
   find /var/www/smartsph -type d -exec chmod 755 {} \;
   chmod -R 775 /var/www/smartsph/storage
   chmod -R 775 /var/www/smartsph/bootstrap/cache
   ```

2. **Remove Development Files**
   ```bash
   rm -rf node_modules
   rm -rf .git
   rm -f .env.example
   ```

3. **Configure Firewall**
   ```bash
   ufw allow 22/tcp   # SSH
   ufw allow 80/tcp   # HTTP
   ufw allow 443/tcp  # HTTPS
   ufw enable
   ```

### Performance Optimization

1. **Enable OPcache**
   ```ini
   ; /etc/php/8.2/fpm/conf.d/10-opcache.ini
   opcache.enable=1
   opcache.memory_consumption=256
   opcache.interned_strings_buffer=16
   opcache.max_accelerated_files=10000
   opcache.revalidate_freq=2
   opcache.fast_shutdown=1
   ```

2. **Configure Redis (Optional)**
   ```bash
   # Install Redis
   apt install redis-server
   
   # Configure Laravel to use Redis
   # Update .env file
   CACHE_DRIVER=redis
   SESSION_DRIVER=redis
   QUEUE_CONNECTION=redis
   ```

## Monitoring & Maintenance

### Log Monitoring

1. **Application Logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Web Server Logs**
   ```bash
   # Nginx
   tail -f /var/log/nginx/smartsph_access.log
   
   # Apache
   tail -f /var/log/apache2/smartsph_access.log
   ```

3. **PHP-FPM Logs**
   ```bash
   tail -f /var/log/php8.2-fpm.log
   ```

### Health Checks

1. **Database Connection**
   ```bash
   php artisan tinker --execute="DB::connection()->getPdo();"
   ```

2. **Cache Functionality**
   ```bash
   php artisan cache:clear
   php artisan config:cache
   ```

3. **Queue Processing**
   ```bash
   php artisan queue:work --stop-when-empty
   ```

### Backup Strategy

1. **Database Backup**
   ```bash
   # MySQL
   mysqldump -u username -p ecommerce_db > backup_$(date +%Y%m%d).sql
   
   # Automated with cron
   0 2 * * * mysqldump -u username -p password ecommerce_db > /backups/db_$(date +\%Y\%m\%d).sql
   ```

2. **File Backup**
   ```bash
   tar -czf /backups/files_$(date +%Y%m%d).tar.gz /var/www/smartsph/storage/app/public
   ```

## Troubleshooting

### Common Issues

1. **500 Internal Server Error**
   - Check PHP error logs
   - Verify file permissions
   - Ensure `.env` file is configured
   - Check database connection

2. **Database Connection Issues**
   - Verify database credentials
   - Ensure database server is running
   - Check firewall rules
   - Test connection manually

3. **Permission Denied**
   - Set correct file ownership
   - Verify directory permissions
   - Check SELinux settings (if applicable)

4. **SSL Certificate Issues**
   - Verify certificate validity
   - Check certificate chain
   - Ensure proper file permissions
   - Test with SSL checker tools

### Debug Commands

```bash
# Check application status
php artisan --version
php artisan config:show

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check queue status
php artisan queue:monitor default

# Test email configuration
php artisan tinker --execute="Mail::raw('Test', function($msg) { $msg->to('test@example.com')->subject('Test'); });"
```

### Performance Monitoring

1. **Use Laravel Telescope** (development only)
2. **Enable query logging** for slow queries
3. **Monitor server resources** with tools like htop, iotop
4. **Set up application monitoring** with services like New Relic, Datadog

### Security Checklist

- [ ] HTTPS enforced
- [ ] Strong passwords for all accounts
- [ ] Regular security updates
- [ ] Firewall configured
- [ ] Database access restricted
- [ ] File upload validation enabled
- [ ] CSRF protection enabled
- [ ] SQL injection protection tested
- [ ] XSS protection enabled
- [ ] Rate limiting configured

For additional support, refer to the Laravel documentation or contact the development team.

---

**Last Updated**: December 2025
**Version**: 1.0
**Compatibility**: Laravel 12.x, PHP 8.2+