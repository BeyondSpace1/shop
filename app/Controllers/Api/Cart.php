<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CartModel;
use CodeIgniter\HTTP\ResponseInterface;

class Cart extends BaseController
{
    protected $cartModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
    }

    public function index()
    {
        try {
            $userId = $this->request->getGet('user_id') ?? 1; // Hardcoded to 1 as per requirements
            $cartItems = $this->cartModel->getCartItems($userId);
            $total = $this->cartModel->getCartTotal($userId);

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'items' => $cartItems,
                    'total' => $total,
                    'count' => count($cartItems)
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to fetch cart items'
                                 ]);
        }
    }

    public function add()
    {
        try {
            $userId = $this->request->getPost('user_id') ?? 1;
            $productId = $this->request->getPost('product_id');
            $quantity = $this->request->getPost('quantity') ?? 1;

            if (!$productId) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Product ID is required'
                                     ]);
            }

            $result = $this->cartModel->addToCart($userId, $productId, $quantity);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Product added to cart successfully'
                ]);
            } else {
                return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Failed to add product to cart'
                                     ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to add product to cart'
                                 ]);
        }
    }

    public function update($id)
    {
        try {
            $quantity = $this->request->getPost('quantity');

            if (!$quantity || $quantity < 1) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Valid quantity is required'
                                     ]);
            }

            $result = $this->cartModel->update($id, ['quantity' => $quantity]);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Cart updated successfully'
                ]);
            } else {
                return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Cart item not found'
                                     ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to update cart'
                                 ]);
        }
    }

    public function remove($id)
    {
        try {
            $result = $this->cartModel->delete($id);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Item removed from cart successfully'
                ]);
            } else {
                return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Cart item not found'
                                     ]);
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to remove item from cart'
                                 ]);
        }
    }
}
