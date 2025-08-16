<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;
use CodeIgniter\HTTP\ResponseInterface;
use Razorpay\Api\Api;

class Checkout extends BaseController
{
    protected $cartModel;
    protected $orderModel;
    protected $orderItemModel;
    protected $paymentModel;
    protected $razorpayApi;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->orderModel = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->paymentModel = new PaymentModel();

        // Initialize Razorpay API
        $keyId = 'rzp_test_R5qtFkeyLLaqD4'; // Replace with your key
        $keySecret = 'hiF2TJZuqWn5HeLl2M6sjH8d'; // Replace with your secret
        $this->razorpayApi = new Api($keyId, $keySecret);
    }

    public function process()
    {
        try {
            $userId = $this->request->getPost('user_id') ?? 1;
            $email = $this->request->getPost('email');
            $contact = $this->request->getPost('contact');

            // Get cart items and total
            $cartItems = $this->cartModel->getCartItems($userId);
            $total = $this->cartModel->getCartTotal($userId);

            if (empty($cartItems)) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Cart is empty'
                                     ]);
            }

            // Create order in database
            $orderData = [
                'user_id' => $userId,
                'total_amount' => $total,
                'payment_status' => 'pending'
            ];
            $orderId = $this->orderModel->insert($orderData);

            // Add order items
            foreach ($cartItems as $item) {
                $this->orderItemModel->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }

            // Create Razorpay order
            $razorpayOrderData = [
                'receipt' => 'order_' . $orderId,
                'amount' => $total * 100, // Amount in paise
                'currency' => 'INR',
                'notes' => [
                    'order_id' => $orderId,
                    'user_id' => $userId
                ]
            ];

            $razorpayOrder = $this->razorpayApi->order->create($razorpayOrderData);

            // Save payment record
            $this->paymentModel->insert([
                'order_id' => $razorpayOrder['id'],
                'amount' => $total,
                'currency' => 'INR',
                'status' => 'created',
                'email' => $email,
                'contact' => $contact
            ]);

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'order_id' => $razorpayOrder['id'],
                    'amount' => $razorpayOrder['amount'],
                    'currency' => $razorpayOrder['currency'],
                    'key' => 'rzp_test_1DP5mmOlF5G5ag' // Your Razorpay key
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Checkout failed: ' . $e->getMessage()
                                 ]);
        }
    }

    public function verifyPayment()
    {
        try {
            $razorpayPaymentId = $this->request->getPost('razorpay_payment_id');
            $razorpayOrderId = $this->request->getPost('razorpay_order_id');
            $razorpaySignature = $this->request->getPost('razorpay_signature');

            // Verify payment signature
            $attributes = [
                'razorpay_order_id' => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
                'razorpay_signature' => $razorpaySignature
            ];

            $this->razorpayApi->utility->verifyPaymentSignature($attributes);

            // Update payment status
            $payment = $this->paymentModel->where('order_id', $razorpayOrderId)->first();
            if ($payment) {
                $this->paymentModel->update($payment['id'], [
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'status' => 'paid'
                ]);

                // Update order status
                $order = $this->orderModel->where('id', $payment['order_id'])->first();
                if ($order) {
                    $this->orderModel->update($order['id'], ['payment_status' => 'paid']);

                    // Clear cart
                    $this->cartModel->where('user_id', $order['user_id'])->delete();
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Payment verified successfully'
            ]);

        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Payment verification failed: ' . $e->getMessage()
                                 ]);
        }
    }
}
