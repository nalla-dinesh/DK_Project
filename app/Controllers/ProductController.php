<?php

namespace App\Controllers;

use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ProductVideoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $products = (new ProductModel())->getActive();

        $data = $this->publicData([
            'activeNav' => 'products',
            'pageTitle' => 'Our Products | SHHIMMERSIP AQUA',
            'metaDesc'  => 'Explore SHHIMMERSIP AQUA packaged drinking water bottles in convenient pack sizes with specifications and downloadable PDF brochures.',
            'products'  => $products,
        ]);

        return view('frontend/products', $data);
    }

    public function detail(string $slug): string
    {
        $productModel = new ProductModel();
        $product = $productModel->where('slug', $slug)->where('status', 1)->first();

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        $images = (new ProductImageModel())->getByProduct((int) $product['id']);
        $videos = (new ProductVideoModel())->getByProduct((int) $product['id']);
        $allProducts = $productModel->getActive();

        $data = $this->publicData([
            'activeNav'   => 'products',
            'pageTitle'   => $product['name'] . ' | SHHIMMERSIP AQUA',
            'metaDesc'    => $product['short_tagline'] ?: $product['name'],
            'product'     => $product,
            'images'      => $images,
            'videos'      => $videos,
            'allProducts' => $allProducts,
        ]);

        return view('frontend/product_detail', $data);
    }
}
