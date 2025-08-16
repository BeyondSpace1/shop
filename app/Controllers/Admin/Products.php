<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductImageModel;

class Products extends BaseController
{
    protected $productModel;
    protected $productImageModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->productImageModel = new ProductImageModel();
    }

    public function index()
    {
        $data['products'] = $this->productModel->getProductsWithImages();
        return view('admin/products/index', $data);
    }

    public function create()
    {
        return view('admin/products/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]',
            'price' => 'required|numeric|greater_than[0]',
            'description' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $productData = [
            'name' => $this->request->getPost('name'),
            'price' => $this->request->getPost('price'),
            'description' => $this->request->getPost('description')
        ];

        $productId = $this->productModel->insert($productData);

        // Handle file uploads
        $files = $this->request->getFiles();
        if (isset($files['images'])) {
            $uploadPath = FCPATH . 'assets/uploads/products/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move($uploadPath, $newName);

                    $this->productImageModel->insert([
                        'product_id' => $productId,
                        'image_path' => 'assets/uploads/products/' . $newName
                    ]);
                }
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Product created successfully');
    }

    public function edit($id)
    {
        $data['product'] = $this->productModel->getProductWithImages($id);
        if (!$data['product']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('admin/products/edit', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]',
            'price' => 'required|numeric|greater_than[0]',
            'description' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $productData = [
            'name' => $this->request->getPost('name'),
            'price' => $this->request->getPost('price'),
            'description' => $this->request->getPost('description')
        ];

        $this->productModel->update($id, $productData);

        // Handle new file uploads
        $files = $this->request->getFiles();
        if (isset($files['images'])) {
            $uploadPath = FCPATH . 'assets/uploads/products/';

            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move($uploadPath, $newName);

                    $this->productImageModel->insert([
                        'product_id' => $id,
                        'image_path' => 'assets/uploads/products/' . $newName
                    ]);
                }
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Product updated successfully');
    }

    public function delete($id)
    {
        $this->productModel->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'Product deleted successfully']);
    }
}
