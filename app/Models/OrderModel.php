<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'total_amount', 'payment_status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getOrdersWithItems()
    {
        return $this->select('orders.*, users.username, COUNT(order_items.id) as item_count')
                    ->join('users', 'users.id = orders.user_id')
                    ->join('order_items', 'order_items.order_id = orders.id', 'left')
                    ->groupBy('orders.id')
                    ->orderBy('orders.created_at', 'DESC')
                    ->findAll();
    }

    public function getOrderWithItems($id)
    {
        $order = $this->select('orders.*, users.username')
                      ->join('users', 'users.id = orders.user_id')
                      ->find($id);

        if ($order) {
            $orderItemModel = new OrderItemModel();
            $order['items'] = $orderItemModel->select('order_items.*, products.name, products.price')
                                           ->join('products', 'products.id = order_items.product_id')
                                           ->where('order_id', $id)
                                           ->findAll();
        }
        return $order;
    }
}
