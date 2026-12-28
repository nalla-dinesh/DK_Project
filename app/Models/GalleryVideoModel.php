<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryVideoModel extends Model
{
    protected $table         = 'gallery_videos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title', 'description', 'youtube_url', 'youtube_id',
        'thumbnail', 'duration', 'sort_order', 'status',
    ];

    public function getActive(): array
    {
        return $this->where('status', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
