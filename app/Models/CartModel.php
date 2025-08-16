<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'cart';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'product_id', 'quantity'];

    public function getCartItems($userId)
    {
        return $this->select('cart.*, products.name, products.price, products.description, GROUP_CONCAT(product_images.image_path) as images')
                    ->join('products', 'products.id = cart.product_id')
                    ->join('product_images', 'product_images.product_id = products.id', 'left')
                    ->where('cart.user_id', $userId)
                    ->groupBy('cart.id')
                    ->findAll();
    }

    public function getCartTotal($userId)
    {
        $result = $this->select('SUM(cart.quantity * products.price) as total')
                       ->join('products', 'products.id = cart.product_id')
                       ->where('cart.user_id', $userId)
                       ->first();
        return $result['total'] ?? 0;
    }

    public function addToCart($userId, $productId, $quantity = 1)
    {
        $existing = $this->where('user_id', $userId)
                         ->where('product_id', $productId)
                         ->first();

        if ($existing) {
            return $this->update($existing['id'], ['quantity' => $existing['quantity'] + $quantity]);
        } else {
            return $this->insert(['user_id' => $userId, 'product_id' => $productId, 'quantity' => $quantity]);
        }
    }
}
