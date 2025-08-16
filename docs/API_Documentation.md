# API Documentation - CI Store

## Base URL
```
http://localhost/shop/public/api/
```

## Authentication
Most API endpoints are public for this demo. In production, implement proper authentication.

## Response Format
All API responses follow this format:
```json
{
    "success": true|false,
    "message": "Description of the result",
    "data": {...} // Response data (on success)
}
```

## Products API

### Get All Products
**GET** `/api/products`

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Product Name",
            "price": "99.99",
            "description": "Product description",
            "images": "image1.jpg,image2.jpg",
            "created_at": "2025-08-16 10:00:00"
        }
    ]
}
```

### Get Product by ID
**GET** `/api/products/{id}`

**Parameters:**
- `id` (integer) - Product ID

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Product Name",
        "price": "99.99",
        "description": "Product description",
        "images": [
            {
                "id": 1,
                "image_path": "assets/uploads/products/image1.jpg"
            }
        ],
        "created_at": "2025-08-16 10:00:00"
    }
}
```

### Create Product
**POST** `/api/products`

**Parameters:**
- `name` (string, required) - Product name
- `price` (decimal, required) - Product price
- `description` (string, required) - Product description

**Response:**
```json
{
    "success": true,
    "message": "Product created successfully",
    "data": {
        "id": 123
    }
}
```

### Update Product
**PUT** `/api/products/{id}`

**Parameters:**
- `id` (integer) - Product ID
- `name` (string, required) - Product name
- `price` (decimal, required) - Product price
- `description` (string, required) - Product description

**Response:**
```json
{
    "success": true,
    "message": "Product updated successfully"
}
```

### Delete Product
**DELETE** `/api/products/{id}`

**Parameters:**
- `id` (integer) - Product ID

**Response:**
```json
{
    "success": true,
    "message": "Product deleted successfully"
}
```

## Cart API

### Get Cart Items
**GET** `/api/cart?user_id={user_id}`

**Parameters:**
- `user_id` (integer, optional) - User ID (defaults to 1)

**Response:**
```json
{
    "success": true,
    "data": {
        "items": [
            {
                "id": 1,
                "user_id": 1,
                "product_id": 1,
                "quantity": 2,
                "name": "Product Name",
                "price": "99.99",
                "images": "image1.jpg"
            }
        ],
        "total": 199.98,
        "count": 1
    }
}
```

### Add Item to Cart
**POST** `/api/cart/add`

**Parameters:**
- `user_id` (integer, optional) - User ID (defaults to 1)
- `product_id` (integer, required) - Product ID
- `quantity` (integer, optional) - Quantity (defaults to 1)

**Response:**
```json
{
    "success": true,
    "message": "Product added to cart successfully"
}
```

### Update Cart Item
**PUT** `/api/cart/update/{id}`

**Parameters:**
- `id` (integer) - Cart item ID
- `quantity` (integer, required) - New quantity

**Response:**
```json
{
    "success": true,
    "message": "Cart updated successfully"
}
```

### Remove Cart Item
**DELETE** `/api/cart/remove/{id}`

**Parameters:**
- `id` (integer) - Cart item ID

**Response:**
```json
{
    "success": true,
    "message": "Item removed from cart successfully"
}
```

## Checkout API

### Process Checkout
**POST** `/api/checkout`

**Parameters:**
- `user_id` (integer, optional) - User ID (defaults to 1)
- `email` (string, required) - Customer email
- `contact` (string, required) - Customer contact number

**Response:**
```json
{
    "success": true,
    "data": {
        "order_id": "order_razorpay_123",
        "amount": 19998,
        "currency": "INR",
        "key": "rzp_test_1DP5mmOlF5G5ag"
    }
}
```

### Verify Payment
**POST** `/api/payment/verify`

**Parameters:**
- `razorpay_payment_id` (string, required) - Razorpay payment ID
- `razorpay_order_id` (string, required) - Razorpay order ID
- `razorpay_signature` (string, required) - Payment signature

**Response:**
```json
{
    "success": true,
    "message": "Payment verified successfully"
}
```

## Error Responses

### Validation Error (400)
```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "name": ["Product name is required"],
        "price": ["Price must be a valid number"]
    }
}
```

### Not Found (404)
```json
{
    "success": false,
    "message": "Product not found"
}
```

### Server Error (500)
```json
{
    "success": false,
    "message": "Failed to process request"
}
```

## Rate Limiting
Currently no rate limiting is implemented. In production, consider implementing rate limiting for API security.

## CORS
CORS headers are not set by default. Configure them in your web server if needed for cross-origin requests.

## Testing the API

### Using cURL

Get all products:
```bash
curl -X GET "http://localhost/shop/public/api/products"
```

Add item to cart:
```bash
curl -X POST "http://localhost/shop/public/api/cart/add" \
  -H "Content-Type: application/json" \
  -d '{"product_id": 1, "quantity": 2}'
```

### Using Postman

1. Import the provided Postman collection
2. Set the base URL to your local installation
3. Test each endpoint with sample data

## WebSocket Support
Currently not implemented. Future versions may include real-time features.

## API Versioning
This is version 1.0 of the API. Future versions will maintain backward compatibility.
