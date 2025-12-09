#!/bin/bash

# SmartShopPH Deployment Script
# This script automates the deployment process for Laravel applications

set -e  # Exit on any error

echo "🚀 Starting SmartShopPH Deployment..."

# Configuration
APP_NAME="SmartShopPH"
APP_PATH="/var/www/smartsph"
BACKUP_PATH="/var/backups/smartsph"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if running as root
if [[ $EUID -eq 0 ]]; then
   print_error "This script should not be run as root for security reasons."
   exit 1
fi

# Check if Laravel is installed
if [ ! -f "artisan" ]; then
    print_error "Laravel application not found. Please run this script from the project root."
    exit 1
fi

print_status "Creating backup..."
mkdir -p $BACKUP_PATH
if [ -d "$APP_PATH" ]; then
    sudo cp -r $APP_PATH $BACKUP_PATH/$APP_NAME"_backup_"$TIMESTAMP
    print_status "Backup created at $BACKUP_PATH/$APP_NAME"_backup_"$TIMESTAMP"
fi

print_status "Installing/updating dependencies..."
composer install --optimize-autoloader --no-dev

print_status "Building frontend assets..."
npm ci
npm run build

print_status "Clearing caches..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

print_status "Running database migrations..."
php artisan migrate --force

print_status "Seeding database..."
php artisan db:seed --force

print_status "Creating storage link..."
php artisan storage:link

print_status "Setting proper permissions..."
sudo chown -R www-data:www-data $APP_PATH
sudo chmod -R 755 $APP_PATH
sudo chmod -R 775 $APP_PATH/storage
sudo chmod -R 775 $APP_PATH/bootstrap/cache

print_status "Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

print_status "Running health checks..."
php artisan tinker --execute="echo 'Laravel is working correctly!'"

print_status "✅ Deployment completed successfully!"

# Optional: Send notification (configure your webhook URL)
# curl -X POST -H 'Content-type: application/json' \
#     --data '{"text":"'$APP_NAME' deployment completed successfully at '$TIMESTAMP'"}' \
#     YOUR_SLACK_WEBHOOK_URL

echo ""
print_status "🎉 SmartShopPH is now live!"
print_status "Don't forget to:"
print_status "1. Update your .env file with production values"
print_status "2. Set up SSL certificate"
print_status "3. Configure payment gateway credentials"
print_status "4. Set up monitoring and backups"
print_status "5. Test all functionality thoroughly"

exit 0