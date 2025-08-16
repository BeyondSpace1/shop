<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\CartModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $orderModel = new OrderModel();
        $cartModel = new CartModel();

        $data = [
            'total_products' => $productModel->countAll(),
            'total_orders' => $orderModel->countAll(),
            'recent_orders' => $orderModel->orderBy('created_at', 'DESC')->limit(5)->findAll()
        ];

        return view('admin/dashboard', $data);
    }
}
