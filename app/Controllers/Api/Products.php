<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductImageModel;
use CodeIgniter\HTTP\ResponseInterface;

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
        try {
            $products = $this->productModel->getProductsWithImages();
            return $this->response->setJSON([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to fetch products'
                                 ]);
        }
    }

    public function show($id)
    {
        try {
            $product = $this->productModel->getProductWithImages($id);
            if (!$product) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Product not found'
                                     ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $product
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to fetch product'
                                 ]);
        }
    }

    public function store()
    {
        try {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'name' => 'required|min_length[3]',
                'price' => 'required|numeric|greater_than[0]',
                'description' => 'required'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Validation failed',
                                         'errors' => $validation->getErrors()
                                     ]);
            }

            $productData = [
                'name' => $this->request->getPost('name'),
                'price' => $this->request->getPost('price'),
                'description' => $this->request->getPost('description')
            ];

            $productId = $this->productModel->insert($productData);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => ['id' => $productId]
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to create product'
                                 ]);
        }
    }

    public function update($id)
    {
        try {
            $product = $this->productModel->find($id);
            if (!$product) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Product not found'
                                     ]);
            }

            $validation = \Config\Services::validation();
            $validation->setRules([
                'name' => 'required|min_length[3]',
                'price' => 'required|numeric|greater_than[0]',
                'description' => 'required'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Validation failed',
                                         'errors' => $validation->getErrors()
                                     ]);
            }

            $productData = [
                'name' => $this->request->getPost('name'),
                'price' => $this->request->getPost('price'),
                'description' => $this->request->getPost('description')
            ];

            $this->productModel->update($id, $productData);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Product updated successfully'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to update product'
                                 ]);
        }
    }

    public function delete($id)
    {
        try {
            $product = $this->productModel->find($id);
            if (!$product) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                                     ->setJSON([
                                         'success' => false,
                                         'message' => 'Product not found'
                                     ]);
            }

            $this->productModel->delete($id);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Product deleted successfully'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                                 ->setJSON([
                                     'success' => false,
                                     'message' => 'Failed to delete product'
                                 ]);
        }
    }
}
