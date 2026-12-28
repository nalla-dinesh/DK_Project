<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SliderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class SliderController extends BaseController
{
    public function index(): string
    {
        $sliders = (new SliderModel())
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/sliders/index', $this->adminData([
            'activeAdmin' => 'sliders',
            'adminTitle'  => 'Home Page Sliders',
            'sliders'     => $sliders,
        ]));
    }

    public function create(): string
    {
        return view('admin/sliders/form', $this->adminData([
            'activeAdmin' => 'sliders',
            'adminTitle'  => 'Add Home Slider',
            'slider'      => null,
        ]));
    }

    public function store(): RedirectResponse
    {
        if (! $this->validateSlider()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = $this->handleImageUpload($this->request->getFile('image'), 'sliders', 4096);
        if ($upload['error']) {
            return redirect()->back()->withInput()->with('error', $upload['error']);
        }
        if (! $upload['filename']) {
            return redirect()->back()->withInput()->with('error', 'Please upload a slider banner image.');
        }

        $data          = $this->collectSliderData();
        $data['image'] = $upload['filename'];
        (new SliderModel())->insert($data);

        return redirect()->to(site_url('admin/sliders'))->with('success', 'Slider slide added.');
    }

    public function edit(int $id): string
    {
        $slider = (new SliderModel())->find($id);
        if (! $slider) {
            throw PageNotFoundException::forPageNotFound('Slider not found.');
        }

        return view('admin/sliders/form', $this->adminData([
            'activeAdmin' => 'sliders',
            'adminTitle'  => 'Edit Home Slider',
            'slider'      => $slider,
        ]));
    }

    public function update(int $id): RedirectResponse
    {
        $model  = new SliderModel();
        $slider = $model->find($id);
        if (! $slider) {
            throw PageNotFoundException::forPageNotFound('Slider not found.');
        }

        if (! $this->validateSlider()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = $this->handleImageUpload($this->request->getFile('image'), 'sliders', 4096);
        if ($upload['error']) {
            return redirect()->back()->withInput()->with('error', $upload['error']);
        }

        $data = $this->collectSliderData();
        if ($upload['filename']) {
            safe_unlink_upload('sliders', $slider['image']);
            $data['image'] = $upload['filename'];
        }
        $model->update($id, $data);

        return redirect()->to(site_url('admin/sliders'))->with('success', 'Slider slide updated.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model  = new SliderModel();
        $slider = $model->find($id);
        if ($slider) {
            safe_unlink_upload('sliders', $slider['image']);
            $model->delete($id);
            return redirect()->to(site_url('admin/sliders'))->with('success', 'Slider slide deleted.');
        }
        return redirect()->to(site_url('admin/sliders'))->with('error', 'Slider not found.');
    }

    private function validateSlider(): bool
    {
        return $this->validate([
            'title'      => 'required|max_length[200]',
            'eyebrow'    => 'permit_empty|max_length[120]',
            'subtitle'   => 'permit_empty|max_length[300]',
            'theme'      => 'required|in_list[light,dark]',
            'btn1_text'  => 'permit_empty|max_length[80]',
            'btn1_link'  => 'permit_empty|max_length[255]',
            'btn2_text'  => 'permit_empty|max_length[80]',
            'btn2_link'  => 'permit_empty|max_length[255]',
            'sort_order' => 'permit_empty|integer',
        ]);
    }

    private function collectSliderData(): array
    {
        return [
            'eyebrow'     => trim((string) $this->request->getPost('eyebrow')),
            'title'       => trim((string) $this->request->getPost('title')),
            'subtitle'    => trim((string) $this->request->getPost('subtitle')),
            'theme'       => (string) $this->request->getPost('theme') === 'dark' ? 'dark' : 'light',
            'show_badges' => $this->request->getPost('show_badges') ? 1 : 0,
            'btn1_text'   => trim((string) $this->request->getPost('btn1_text')),
            'btn1_link'   => $this->sanitizeLink((string) $this->request->getPost('btn1_link')),
            'btn2_text'   => trim((string) $this->request->getPost('btn2_text')),
            'btn2_link'   => $this->sanitizeLink((string) $this->request->getPost('btn2_link')),
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?: 0),
            'status'      => $this->request->getPost('status') ? 1 : 0,
        ];
    }

    private function sanitizeLink(string $link): string
    {
        $link = trim($link);
        if ($link === '') {
            return '';
        }
        if (preg_match('/^https?:\/\//i', $link) || (str_starts_with($link, '/') && ! str_starts_with($link, '//'))) {
            return $link;
        }
        return '';
    }
}
