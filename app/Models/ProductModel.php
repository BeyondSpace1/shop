<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'price', 'description'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getProductsWithImages()
    {
        return $this->select('products.*, GROUP_CONCAT(product_images.image_path) as images')
                    ->join('product_images', 'product_images.product_id = products.id', 'left')
                    ->groupBy('products.id')
                    ->findAll();
    }

    public function getProductWithImages($id)
    {
        $product = $this->find($id);
        if ($product) {
            $imageModel = new ProductImageModel();
            $product['images'] = $imageModel->where('product_id', $id)->findAll();
        }
        return $product;
    }
}
