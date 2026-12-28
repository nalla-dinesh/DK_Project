<?php

namespace App\Models;

use CodeIgniter\Model;

class BranchModel extends Model
{
    protected $table         = 'branches';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'label_badge', 'address', 'city', 'state', 'pincode',
        'phone', 'email', 'map_embed_url', 'map_query',
        'is_primary', 'sort_order', 'status',
    ];

    public function getActive(): array
    {
        return $this->where('status', 1)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
