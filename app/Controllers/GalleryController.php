<?php

namespace App\Controllers;

use App\Models\GalleryImageModel;
use App\Models\GalleryVideoModel;

class GalleryController extends BaseController
{
    public function images(): string
    {
        $images = (new GalleryImageModel())->getActive();
        $categories = gallery_categories();

        $data = $this->publicData([
            'activeNav'  => 'gallery',
            'pageTitle'  => 'Image Gallery | SHHIMMERSIP AQUA',
            'images'     => $images,
            'categories' => $categories,
        ]);

        return view('frontend/gallery_images', $data);
    }

    public function videos(): string
    {
        $videos = (new GalleryVideoModel())->getActive();

        $data = $this->publicData([
            'activeNav' => 'gallery',
            'pageTitle' => 'Video Gallery | SHHIMMERSIP AQUA',
            'videos'    => $videos,
        ]);

        return view('frontend/gallery_videos', $data);
    }
}
