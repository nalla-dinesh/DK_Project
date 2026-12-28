<?php

namespace App\Models;

use CodeIgniter\Model;

class SliderModel extends Model
{
    protected $table         = 'sliders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'image', 'eyebrow', 'title', 'subtitle', 'theme', 'show_badges',
        'btn1_text', 'btn1_link', 'btn2_text', 'btn2_link',
        'sort_order', 'status',
    ];

    public function getActive(): array
    {
        return $this->where('status', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
