<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductVideoModel extends Model
{
    protected $table         = 'product_videos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';
    protected $allowedFields = ['product_id', 'title', 'youtube_url', 'youtube_id', 'sort_order'];

    public function getByProduct(int $productId): array
    {
        return $this->where('product_id', $productId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
