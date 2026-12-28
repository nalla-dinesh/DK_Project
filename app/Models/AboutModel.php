<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutModel extends Model
{
    protected $table         = 'about_us';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = '';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = [
        'page_title', 'banner_image', 'heading', 'description',
        'feature_image', 'mission', 'vision', 'values_title', 'values_text',
    ];

    public function getAbout(): array
    {
        return $this->first() ?? [
            'id'            => 1,
            'page_title'    => 'About Us',
            'banner_image'  => 'banner.jpg',
            'heading'       => 'Delivering Pure & Safe Drinking Water',
            'description'   => '',
            'feature_image' => 'facility.jpg',
            'mission'       => '',
            'vision'        => '',
            'values_title'  => 'Quality | Hygiene | Trust | Responsibility',
            'values_text'   => '',
        ];
    }
}
