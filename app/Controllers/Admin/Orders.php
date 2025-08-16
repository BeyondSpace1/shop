<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class Orders extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    public function index()
    {
        $data['orders'] = $this->orderModel->getOrdersWithItems();
        return view('admin/orders/index', $data);
    }

    public function view($id)
    {
        $data['order'] = $this->orderModel->getOrderWithItems($id);
        if (!$data['order']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('admin/orders/view', $data);
    }
}
