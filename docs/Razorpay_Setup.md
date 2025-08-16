# Razorpay Integration Setup Guide

This guide will walk you through setting up Razorpay payment gateway integration for the CI Store application.

## Prerequisites
- Active Razorpay merchant account
- Valid business documents for KYC
- CI Store application installed and running

## Step 1: Create Razorpay Account

1. Visit [Razorpay Dashboard](https://dashboard.razorpay.com/)
2. Click "Sign Up" and create an account
3. Provide your business details:
   - Business name
   - Business type
   - Contact information
   - Business address

## Step 2: Account Verification & KYC

### Documents Required:
- **Individual**: PAN Card, Aadhaar Card, Bank Account Proof
- **Partnership**: Partnership Deed, PAN Cards of Partners, Bank Account Proof
- **Private Limited**: Certificate of Incorporation, PAN Card, Bank Account Proof
- **Proprietorship**: Shop & Establishment License, PAN Card, Bank Account Proof

### KYC Process:
1. Login to Razorpay Dashboard
2. Navigate to "Settings" > "Account & Settings"
3. Complete the KYC form with required documents
4. Submit for verification (Usually takes 24-48 hours)

## Step 3: Generate API Keys

### For Testing (Test Mode):
1. Login to Razorpay Dashboard
2. Switch to "Test Mode" in the top-left corner
3. Navigate to "Settings" > "API Keys"
4. Click "Generate Test Key"
5. Copy both Key ID and Key Secret

### For Production (Live Mode):
1. Ensure KYC is completed and approved
2. Switch to "Live Mode"
3. Navigate to "Settings" > "API Keys"
4. Click "Generate Live Key"
5. Copy both Key ID and Key Secret

## Step 4: Configure CI Store Application

### Update Checkout Controller
Edit `app/Controllers/Api/Checkout.php`:

```php
// Replace these with your actual keys
$keyId = 'rzp_test_1DP5mmOlF5G5ag';     // Your Test Key ID
$keySecret = 'PdcBwhRLkMed1g1icdoR9gHjPaul2a'; // Your Test Key Secret

// For production, use live keys:
// $keyId = 'rzp_live_your_live_key_id';
// $keySecret = 'your_live_key_secret';
```

### Update Frontend JavaScript
Edit the main layout file `app/Views/layouts/main.php`:

```javascript
const options = {
    key: 'rzp_test_1DP5mmOlF5G5ag', // Replace with your Key ID
    amount: response.data.amount,
    currency: response.data.currency,
    order_id: response.data.order_id,
    name: 'CI Store',
    description: 'Purchase from CI Store',
    // ... other options
};
```

## Step 5: Install Razorpay PHP SDK

The application already includes Razorpay integration, but if setting up fresh:

```bash
composer require razorpay/razorpay
```

## Step 6: Configure Webhooks (Optional)

Webhooks provide real-time payment status updates:

1. In Razorpay Dashboard, go to "Settings" > "Webhooks"
2. Click "Add New Webhook"
3. Set URL: `https://yourdomain.com/api/webhook/razorpay`
4. Select events:
   - payment.authorized
   - payment.captured
   - payment.failed
   - order.paid
5. Set secret (use in your webhook handler)

### Webhook Handler (Optional)
Create `app/Controllers/Api/Webhook.php`:

```php
<?php
namespace App\Controllers\Api;

use App\Controllers\BaseController;
use Razorpay\Api\Api;

class Webhook extends BaseController
{
    public function razorpay()
    {
        $webhookSecret = 'your_webhook_secret';
        $webhookSignature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'];
        $webhookBody = file_get_contents('php://input');

        // Verify webhook signature
        $expectedSignature = hash_hmac('sha256', $webhookBody, $webhookSecret);

        if ($webhookSignature === $expectedSignature) {
            $event = json_decode($webhookBody, true);

            // Handle different events
            switch ($event['event']) {
                case 'payment.captured':
                    // Update order status to paid
                    break;
                case 'payment.failed':
                    // Update order status to failed
                    break;
            }
        }

        return $this->response->setStatusCode(200);
    }
}
```

## Step 7: Testing Integration

### Test Cards for Testing:
- **Success**: 4111 1111 1111 1111
- **Failure**: 4000 0000 0000 0002
- **CVV**: Any 3 digits
- **Expiry**: Any future date

### Test Flow:
1. Add products to cart
2. Click checkout
3. Use test card details
4. Complete payment
5. Verify order status updates

## Step 8: Go Live Checklist

Before switching to live mode:

✅ **Account Setup**
- KYC completed and approved
- Bank account verified
- Business documents approved

✅ **Integration Testing**
- All payment flows tested
- Error handling implemented
- Webhook integration working

✅ **Security**
- API keys stored securely
- SSL certificate installed
- Payment data not logged

✅ **Configuration**
- Live API keys configured
- Test mode disabled
- Production URLs updated

## Common Issues & Solutions

### Issue: "Key ID is invalid"
**Solution**: Ensure you're using the correct key for the current mode (Test/Live)

### Issue: "Signature verification failed"
**Solution**: Check that you're using the correct key secret for signature generation

### Issue: "Payment not updating order status"
**Solution**: Verify your payment verification endpoint is working correctly

### Issue: "CORS errors in browser"
**Solution**: Configure proper CORS headers in your web server

## Security Best Practices

1. **Never expose API secrets** in frontend code
2. **Use HTTPS** for all payment pages
3. **Validate all inputs** on server side
4. **Implement rate limiting** for API endpoints
5. **Log payment attempts** for audit purposes
6. **Store sensitive data securely** using environment variables

## Environment Variables Setup

Create `.env` file:
```env
RAZORPAY_KEY_ID=rzp_test_your_key_id
RAZORPAY_KEY_SECRET=your_key_secret
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
```

Update controller to use environment variables:
```php
$keyId = env('RAZORPAY_KEY_ID');
$keySecret = env('RAZORPAY_KEY_SECRET');
```

## Support & Resources

- [Razorpay Documentation](https://razorpay.com/docs/)
- [Razorpay PHP SDK](https://github.com/razorpay/razorpay-php)
- [Razorpay Support](https://razorpay.com/support/)
- [Integration Examples](https://github.com/razorpay/razorpay-php-testapp)

## Troubleshooting

### Debug Mode
Enable debug mode in your application to see detailed error messages:

```php
// In app/Config/App.php
public $CI_ENVIRONMENT = 'development';
```

### Check Logs
Monitor Razorpay dashboard for failed payments and error details.

### Test Environment
Always test new changes in Razorpay test mode before going live.

## Next Steps

After successful integration:
1. Implement subscription payments (if needed)
2. Add invoice generation
3. Set up automatic settlements
4. Implement refund management
5. Add payment analytics
