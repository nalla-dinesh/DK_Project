<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BranchModel;
use App\Models\EnquiryModel;
use App\Models\GalleryImageModel;
use App\Models\GalleryVideoModel;
use App\Models\ProductModel;
use App\Models\SliderModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $counts = [
            'products'  => (new ProductModel())->countAllResults(),
            'sliders'   => (new SliderModel())->countAllResults(),
            'images'    => (new GalleryImageModel())->countAllResults(),
            'videos'    => (new GalleryVideoModel())->countAllResults(),
            'branches'  => (new BranchModel())->countAllResults(),
            'enquiries' => (new EnquiryModel())->countAllResults(),
        ];

        $recentEnquiries = (new EnquiryModel())
            ->orderBy('id', 'DESC')
            ->findAll(5);

        return view('admin/dashboard', $this->adminData([
            'activeAdmin'     => 'dashboard',
            'adminTitle'      => 'Dashboard',
            'counts'          => $counts,
            'recentEnquiries' => $recentEnquiries,
        ]));
    }
}
