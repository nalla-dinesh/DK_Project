<?php

namespace App\Controllers;

use App\Models\AboutModel;
use App\Models\BranchModel;
use App\Models\EnquiryModel;
use App\Models\GalleryImageModel;
use App\Models\ProductModel;
use App\Models\SliderModel;
use CodeIgniter\HTTP\RedirectResponse;

class HomeController extends BaseController
{
    public function index(): string
    {
        $sliders        = (new SliderModel())->getActive();
        $about          = (new AboutModel())->getAbout();
        $allProducts    = (new ProductModel())->getActive();
        $products       = (new ProductModel())->getActive(true);
        if (empty($products)) {
            $products = array_slice($allProducts, 0, 4);
        }
        $galleryPreview = array_slice((new GalleryImageModel())->getActive(), 0, 6);

        $data = $this->publicData([
            'activeNav'         => 'home',
            'isHomePage'        => true,
            'pageTitle'         => 'Pure Water for a Healthier Life | SHHIMMERSIP AQUA',
            'sliders'           => $sliders,
            'about'             => $about,
            'products'          => $products,
            'totalProducts'     => count($allProducts),
            'galleryPreview'    => $galleryPreview,
            'galleryCategories' => gallery_categories(),
        ]);

        return view('frontend/home', $data);
    }

    public function about(): string
    {
        $about = (new AboutModel())->getAbout();

        $data = $this->publicData([
            'activeNav' => 'about',
            'pageTitle' => ($about['page_title'] ?: 'About Us') . ' | SHHIMMERSIP AQUA',
            'about'     => $about,
        ]);

        return view('frontend/about', $data);
    }

    public function quality(): string
    {
        $data = $this->publicData([
            'activeNav' => 'quality',
            'pageTitle' => 'Quality & Purity | SHHIMMERSIP AQUA',
            'metaDesc'  => 'Discover SHHIMMERSIP AQUA multi-stage purification process — filtration, RO, UV sterilization, ozonation, and quality testing.',
        ]);

        return view('frontend/quality', $data);
    }

    public function sustainability(): string
    {
        $data = $this->publicData([
            'activeNav' => 'sustainability',
            'pageTitle' => 'Sustainability | SHHIMMERSIP AQUA',
            'metaDesc'  => 'SHHIMMERSIP AQUA commitment to recyclable PET packaging, reduced waste, and water conservation.',
        ]);

        return view('frontend/sustainability', $data);
    }

    public function contact(): string
    {
        $branches = (new BranchModel())->getActive();
        $products = (new ProductModel())->getActive();

        $data = $this->publicData([
            'activeNav' => 'contact',
            'pageTitle' => 'Contact Us | SHHIMMERSIP AQUA',
            'branches'  => $branches,
            'products'  => $products,
        ]);

        return view('frontend/contact', $data);
    }

    public function submitEnquiry(): RedirectResponse
    {
        // Simple honeypot spam check
        if (trim((string) $this->request->getPost('website_hp')) !== '') {
            return redirect()->back()->with('success', 'Thank you! Your enquiry has been received.');
        }

        // Per-IP basic rate limit (5 enquiries per 10 minutes)
        $throttler = service('throttler');
        if ($throttler && $throttler->check(md5('enquiry_' . $this->request->getIPAddress()), 10, 600) === false) {
            return redirect()->back()->withInput()->with('error', 'Too many requests. Please wait a few minutes or message us on WhatsApp.');
        }

        $rules = [
            'name'       => 'required|min_length[2]|max_length[120]',
            'mobile'     => 'required|min_length[7]|max_length[40]',
            'email'      => 'permit_empty|valid_email|max_length[150]',
            'subject'    => 'permit_empty|max_length[180]',
            'product_id' => 'permit_empty|integer',
            'message'    => 'required|min_length[5]|max_length[2000]',
        ];

        $isModal = $this->request->getPost('source') === 'modal';

        if (! $this->validate($rules)) {
            $redir = redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            if ($isModal) {
                $redir->with('open_enquiry_modal', true);
            }
            return $redir;
        }

        $productId = $this->request->getPost('product_id');
        $productId = ($productId !== null && $productId !== '' && ctype_digit((string) $productId))
            ? (int) $productId
            : null;
        if ($productId !== null && ! (new ProductModel())->find($productId)) {
            $productId = null;
        }

        (new EnquiryModel())->insert([
            'name'       => trim((string) $this->request->getPost('name')),
            'mobile'     => trim((string) $this->request->getPost('mobile')),
            'email'      => trim((string) $this->request->getPost('email')),
            'subject'    => trim((string) ($this->request->getPost('subject') ?: 'General Enquiry')),
            'product_id' => $productId,
            'message'    => trim((string) $this->request->getPost('message')),
            'is_read'    => 0,
            'ip_address' => (string) $this->request->getIPAddress(),
        ]);

        return redirect()->back()->with('success', 'Thank you! Your enquiry has been submitted successfully. Our team will contact you soon.');
    }
}
