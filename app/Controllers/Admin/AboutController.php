<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AboutModel;
use CodeIgniter\HTTP\RedirectResponse;

class AboutController extends BaseController
{
    public function edit(): string
    {
        $about = (new AboutModel())->getAbout();

        return view('admin/about', $this->adminData([
            'activeAdmin' => 'about',
            'adminTitle'  => 'About Us Page',
            'about'       => $about,
        ]));
    }

    public function update(): RedirectResponse
    {
        $rules = [
            'page_title'   => 'required|max_length[150]',
            'heading'      => 'required|max_length[200]',
            'description'  => 'required|max_length[10000]',
            'mission'      => 'permit_empty|max_length[2000]',
            'vision'       => 'permit_empty|max_length[2000]',
            'values_title' => 'permit_empty|max_length[200]',
            'values_text'  => 'permit_empty|max_length[2000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model   = new AboutModel();
        $current = $model->first();

        $bannerUpload = $this->handleImageUpload($this->request->getFile('banner_image'), 'about', 4096);
        if ($bannerUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Banner Image: ' . $bannerUpload['error']);
        }

        $featUpload = $this->handleImageUpload($this->request->getFile('feature_image'), 'about', 4096);
        if ($featUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Feature Image: ' . $featUpload['error']);
        }

        $data = [
            'page_title'   => trim((string) $this->request->getPost('page_title')),
            'heading'      => trim((string) $this->request->getPost('heading')),
            'description'  => trim((string) $this->request->getPost('description')),
            'mission'      => trim((string) $this->request->getPost('mission')),
            'vision'       => trim((string) $this->request->getPost('vision')),
            'values_title' => trim((string) $this->request->getPost('values_title')),
            'values_text'  => trim((string) $this->request->getPost('values_text')),
        ];

        if ($bannerUpload['filename']) {
            if (! empty($current['banner_image'])) {
                safe_unlink_upload('about', $current['banner_image']);
            }
            $data['banner_image'] = $bannerUpload['filename'];
        }
        if ($featUpload['filename']) {
            if (! empty($current['feature_image'])) {
                safe_unlink_upload('about', $current['feature_image']);
            }
            $data['feature_image'] = $featUpload['filename'];
        }

        if ($current) {
            $model->update($current['id'], $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to(site_url('admin/about'))->with('success', 'About Us page updated successfully.');
    }
}
