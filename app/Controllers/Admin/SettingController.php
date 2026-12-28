<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BranchModel;
use App\Models\SettingModel;
use CodeIgniter\HTTP\RedirectResponse;

class SettingController extends BaseController
{
    public function index(): string
    {
        $settings = (new SettingModel())->getSettings();
        $branches = (new BranchModel())
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/settings', $this->adminData([
            'activeAdmin' => 'settings',
            'adminTitle'  => 'Basic Details & Branches',
            'settings'    => $settings,
            'branches'    => $branches,
        ]));
    }

    public function update(): RedirectResponse
    {
        $rules = [
            'site_name'        => 'required|max_length[150]',
            'tagline'          => 'permit_empty|max_length[150]',
            'company_name'     => 'permit_empty|max_length[200]',
            'description'      => 'permit_empty|max_length[2000]',
            'phone'            => 'permit_empty|max_length[60]',
            'email'            => 'permit_empty|valid_email|max_length[150]',
            'fssai_no'         => 'permit_empty|max_length[60]',
            'whatsapp_number'  => 'permit_empty|max_length[30]',
            'whatsapp_message' => 'permit_empty|max_length[255]',
            'facebook_url'     => 'permit_empty|valid_url_strict[http,https]|max_length[255]',
            'instagram_url'    => 'permit_empty|valid_url_strict[http,https]|max_length[255]',
            'youtube_url'      => 'permit_empty|valid_url_strict[http,https]|max_length[255]',
            'linkedin_url'     => 'permit_empty|valid_url_strict[http,https]|max_length[255]',
            'twitter_url'      => 'permit_empty|valid_url_strict[http,https]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model   = new SettingModel();
        $current = $model->first();

        $logoUpload = $this->handleImageUpload($this->request->getFile('logo'), 'branding', 2048);
        if ($logoUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Logo: ' . $logoUpload['error']);
        }

        $favUpload = $this->handleImageUpload($this->request->getFile('favicon'), 'branding', 512, true);
        if ($favUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Favicon: ' . $favUpload['error']);
        }

        $waDigits = preg_replace('/\D+/', '', (string) $this->request->getPost('whatsapp_number'));

        $payload = [
            'site_name'          => trim((string) $this->request->getPost('site_name')),
            'tagline'            => trim((string) $this->request->getPost('tagline')),
            'company_name'       => trim((string) $this->request->getPost('company_name')),
            'description'        => trim((string) $this->request->getPost('description')),
            'phone'              => trim((string) $this->request->getPost('phone')),
            'email'              => trim((string) $this->request->getPost('email')),
            'fssai_no'           => trim((string) $this->request->getPost('fssai_no')),
            'whatsapp_number'    => $waDigits,
            'whatsapp_message'   => trim((string) $this->request->getPost('whatsapp_message')),
            'whatsapp_home_only' => $this->request->getPost('whatsapp_home_only') ? 1 : 0,
            'facebook_url'       => trim((string) $this->request->getPost('facebook_url')),
            'instagram_url'      => trim((string) $this->request->getPost('instagram_url')),
            'youtube_url'        => trim((string) $this->request->getPost('youtube_url')),
            'linkedin_url'       => trim((string) $this->request->getPost('linkedin_url')),
            'twitter_url'        => trim((string) $this->request->getPost('twitter_url')),
        ];

        if ($logoUpload['filename']) {
            if (! empty($current['logo'])) {
                safe_unlink_upload('branding', $current['logo']);
            }
            $payload['logo'] = $logoUpload['filename'];
        }

        if ($favUpload['filename']) {
            if (! empty($current['favicon'])) {
                safe_unlink_upload('branding', $current['favicon']);
            }
            $payload['favicon'] = $favUpload['filename'];
        }

        if ($current) {
            $model->update($current['id'], $payload);
        } else {
            $model->insert($payload);
        }

        return redirect()->to(site_url('admin/settings'))->with('success', 'Website details & WhatsApp settings saved.');
    }
}
