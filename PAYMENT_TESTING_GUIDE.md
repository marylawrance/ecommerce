# SmartShopPH Payment Testing Guide

This guide covers testing all payment flows for the SmartShopPH e-commerce platform.

## Payment Methods Implemented

1. **PayPal Sandbox** - Full PayPal integration with sandbox environment
2. **Cash on Delivery** - Manual payment confirmation
3. **Demo Payment** - Fallback when PayPal is not configured

## PayPal Sandbox Testing

### Prerequisites

1. **PayPal Developer Account**
   - Create account at https://developer.paypal.com/
   - Create a new application in the dashboard
   - Obtain Client ID and Client Secret

2. **Environment Configuration**
   ```env
   # .env file
   PAYPAL_CLIENT_ID=your_sandbox_client_id
   PAYPAL_CLIENT_SECRET=your_sandbox_client_secret
   PAYPAL_MODE=sandbox
   ```

### Test Scenarios

#### 1. Successful PayPal Payment

**Steps:**
1. Add products to cart
2. Proceed to checkout
3. Fill shipping information
4. Select "PayPal" payment method
5. Click "Place Order"
6. Complete PayPal payment with test credentials
7. Return to merchant site

**Expected Result:**
- Order status changes to "Processing"
- Payment status changes to "Paid"
- Payment ID stored in order record
- Success message displayed
- Order confirmation email sent

**Test Credentials:**
- Email: sb-buyer@personal.example.com
- Password: buyer123!

#### 2. PayPal Payment Cancellation

**Steps:**
1. Add products to cart
2. Proceed to checkout
3. Select "PayPal" payment method
4. Click "Place Order"
5. Cancel PayPal payment

**Expected Result:**
- Order remains in "Pending" status
- Payment status remains "Pending"
- User redirected to order page
- Appropriate cancellation message displayed

#### 3. PayPal Payment Failure

**Steps:**
1. Add products to cart
2. Proceed to checkout
3. Select "PayPal" payment method
4. Use invalid PayPal credentials

**Expected Result:**
- Payment fails gracefully
- Order remains in "Pending" status
- Error message displayed
- User can retry or select different payment method

### Testing with Mock Data

For testing without actual PayPal credentials:

```php
// In PayPalService.php, the service will automatically fall back to demo mode
// if PayPal credentials are not configured or API calls fail
```

## Cash on Delivery Testing

### Test Scenarios

#### 1. Successful Cash on Delivery Order

**Steps:**
1. Add products to cart
2. Proceed to checkout
3. Fill shipping information
4. Select "Cash on Delivery" payment method
5. Click "Place Order"

**Expected Result:**
- Order status changes to "Processing"
- Payment status remains "Pending"
- Order confirmation created
- Email sent to customer
- Admin receives notification

#### 2. Order Cancellation (Before Delivery)

**Steps:**
1. Create Cash on Delivery order
2. Access order from user dashboard
3. Click "Cancel Order"

**Expected Result:**
- Order status changes to "Cancelled"
- Cannot cancel if order is already shipped
- Appropriate success/error message displayed

## Database Testing

### Check Order Records

```sql
-- Verify order creation
SELECT * FROM orders WHERE user_id = 1 ORDER BY created_at DESC LIMIT 5;

-- Check payment status
SELECT order_number, payment_status, status, payment_id FROM orders;

-- Verify order items
SELECT oi.*, p.name, p.price 
FROM order_items oi 
JOIN products p ON oi.product_id = p.id 
WHERE oi.order_id = 1;
```

### Check Payment Logs

```bash
# Check application logs
tail -f storage/logs/laravel.log

# Filter PayPal related logs
grep -i paypal storage/logs/laravel.log
```

## API Testing

### PayPal Order Creation

```bash
# Test PayPal order creation via API
curl -X POST http://localhost/api/paypal/create-order \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer your_token" \
  -d '{
    "order_id": 1,
    "amount": 99.99,
    "currency": "USD"
  }'
```

### Payment Status Check

```bash
# Check order payment status
curl -X GET http://localhost/api/orders/1/payment-status \
  -H "Authorization: Bearer your_token"
```

## Frontend Testing

### Test User Interface

1. **Payment Method Selection**
   - Verify radio buttons work correctly
   - Test conditional form fields
   - Check validation messages

2. **Order Confirmation**
   - Test success page display
   - Verify order summary information
   - Check payment confirmation details

3. **Error Handling**
   - Test network error scenarios
   - Verify timeout handling
   - Check payment failure messages

### Browser Testing

Test in multiple browsers:
- Chrome
- Firefox
- Safari
- Edge

Test responsive design:
- Desktop
- Tablet
- Mobile

## Security Testing

### CSRF Protection

1. Verify CSRF tokens are present in payment forms
2. Test that forms fail without valid CSRF tokens
3. Check that sensitive actions require authentication

### Payment Security

1. **HTTPS Testing**
   - Ensure all payment pages use HTTPS
   - Verify SSL certificate is valid
   - Test mixed content warnings

2. **Input Validation**
   - Test SQL injection attempts
   - Verify XSS protection
   - Check input sanitization

3. **Session Management**
   - Test session timeout
   - Verify secure session handling
   - Check logout functionality

## Performance Testing

### Load Testing

1. **Concurrent Users**
   - Test with 10+ concurrent payment attempts
   - Monitor database performance
   - Check for race conditions

2. **PayPal API Response Time**
   - Measure response times
   - Test timeout handling
   - Verify error recovery

### Database Performance

```sql
-- Check for slow queries
EXPLAIN SELECT * FROM orders WHERE user_id = 1 AND payment_status = 'pending';

-- Monitor order creation rate
SELECT DATE(created_at) as date, COUNT(*) as orders_per_day 
FROM orders 
GROUP BY DATE(created_at) 
ORDER BY date DESC;
```

## Error Scenarios Testing

### Network Issues

1. **Connection Timeout**
   - Simulate network timeout during PayPal API call
   - Verify graceful error handling
   - Test retry mechanism

2. **PayPal Service Unavailable**
   - Test behavior when PayPal API is down
   - Verify fallback to demo mode
   - Check user experience during outage

### Database Issues

1. **Connection Failure**
   - Simulate database connection failure
   - Verify error handling
   - Test rollback mechanisms

2. **Data Corruption**
   - Test with invalid order data
   - Verify data validation
   - Check recovery procedures

## Admin Panel Testing

### Order Management

1. **View Orders**
   - Test order filtering
   - Verify payment status display
   - Check order details view

2. **Update Order Status**
   - Change order status manually
   - Test status transitions
   - Verify audit logging

3. **Payment Tracking**
   - View PayPal transaction IDs
   - Check payment history
   - Test payment reconciliation

## Test Data Setup

### Create Test Users

```php
// Run in tinker
$user = User::create([
    'name' => 'Test Customer',
    'email' => 'test@example.com',
    'password' => Hash::make('password123')
]);

$profile = UserProfile::create([
    'user_id' => $user->id,
    'first_name' => 'Test',
    'last_name' => 'Customer',
    'phone' => '+1234567890',
    'address' => '123 Test St',
    'city' => 'Test Municipal',
    'state' => 'TS',
    'zip' => '12345',
    'country' => 'United States'
]);
```

### Create Test Products

```php
// Run in tinker
$category = Category::first();
$product = Product::create([
    'name' => 'Test Product',
    'slug' => 'test-product',
    'description' => 'A test product for payment testing',
    'price' => 29.99,
    'stock' => 100,
    'category_id' => $category->id,
    'is_active' => true
]);
```

## Automated Testing

### Unit Tests

```bash
# Run PayPal service tests
php artisan test --filter=PayPalServiceTest

# Run payment controller tests
php artisan test --filter=PaymentControllerTest
```

### Feature Tests

```php
// Example test for PayPal payment
public function test_paypal_payment_process()
{
    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);
    
    $response = $this->actingAs($user)
        ->post(route('payment.paypal', $order), [
            'payment_method' => 'paypal'
        ]);
    
    $response->assertRedirect(); // Should redirect to PayPal
}
```

## Troubleshooting

### Common Issues

1. **PayPal Authentication Fails**
   - Check Client ID and Secret
   - Verify sandbox/live mode setting
   - Check API endpoint accessibility

2. **Payment Not Recording**
   - Verify database connection
   - Check order validation
   - Review application logs

3. **Email Not Sending**
   - Check mail configuration
   - Verify SMTP settings
   - Test email connectivity

### Debug Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check application status
php artisan --version
php artisan config:show

# Test PayPal connection
php artisan tinker --execute="
\$service = new App\Services\PayPalService();
\$token = \$service->getAccessToken();
echo \$token ? 'PayPal connected successfully' : 'PayPal connection failed';
"
```

## Test Checklist

- [ ] PayPal sandbox integration works
- [ ] PayPal payment processing successful
- [ ] PayPal payment cancellation handled
- [ ] Cash on Delivery order creation works
- [ ] Order status updates correctly
- [ ] Payment status updates correctly
- [ ] Email notifications sent
- [ ] Admin panel shows correct data
- [ ] Security measures working
- [ ] Error handling graceful
- [ ] Performance acceptable
- [ ] Mobile responsive design
- [ ] Cross-browser compatibility

---

**Last Updated**: December 2025
**Version**: 1.0
**Compatibility**: Laravel 12.x, PayPal API v2