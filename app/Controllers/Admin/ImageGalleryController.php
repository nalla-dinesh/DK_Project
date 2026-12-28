<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryImageModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class ImageGalleryController extends BaseController
{
    public function index(): string
    {
        $images = (new GalleryImageModel())
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/gallery/images_index', $this->adminData([
            'activeAdmin' => 'gallery_images',
            'adminTitle'  => 'Image Gallery',
            'images'      => $images,
            'categories'  => gallery_categories(),
        ]));
    }

    public function create(): string
    {
        return view('admin/gallery/image_form', $this->adminData([
            'activeAdmin' => 'gallery_images',
            'adminTitle'  => 'Add Gallery Image',
            'item'        => null,
            'categories'  => gallery_categories(),
        ]));
    }

    public function store(): RedirectResponse
    {
        $allowedCats = implode(',', array_keys(gallery_categories()));
        $rules = [
            'title'      => 'required|max_length[200]',
            'category'   => "required|in_list[{$allowedCats}]",
            'sort_order' => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = $this->handleImageUpload($this->request->getFile('image'), 'gallery', 4096);
        if ($upload['error']) {
            return redirect()->back()->withInput()->with('error', $upload['error']);
        }
        if (! $upload['filename']) {
            return redirect()->back()->withInput()->with('error', 'Please select an image file to upload.');
        }

        (new GalleryImageModel())->insert([
            'title'      => trim((string) $this->request->getPost('title')),
            'category'   => (string) $this->request->getPost('category'),
            'image'      => $upload['filename'],
            'sort_order' => (int) ($this->request->getPost('sort_order') ?: 0),
            'status'     => $this->request->getPost('status') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/gallery/images'))->with('success', 'Gallery image uploaded.');
    }

    public function edit(int $id): string
    {
        $item = (new GalleryImageModel())->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Image not found.');
        }

        return view('admin/gallery/image_form', $this->adminData([
            'activeAdmin' => 'gallery_images',
            'adminTitle'  => 'Edit Gallery Image',
            'item'        => $item,
            'categories'  => gallery_categories(),
        ]));
    }

    public function update(int $id): RedirectResponse
    {
        $model = new GalleryImageModel();
        $item  = $model->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Image not found.');
        }

        $allowedCats = implode(',', array_keys(gallery_categories()));
        $rules = [
            'title'      => 'required|max_length[200]',
            'category'   => "required|in_list[{$allowedCats}]",
            'sort_order' => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = $this->handleImageUpload($this->request->getFile('image'), 'gallery', 4096);
        if ($upload['error']) {
            return redirect()->back()->withInput()->with('error', $upload['error']);
        }

        $data = [
            'title'      => trim((string) $this->request->getPost('title')),
            'category'   => (string) $this->request->getPost('category'),
            'sort_order' => (int) ($this->request->getPost('sort_order') ?: 0),
            'status'     => $this->request->getPost('status') ? 1 : 0,
        ];

        if ($upload['filename']) {
            safe_unlink_upload('gallery', $item['image']);
            $data['image'] = $upload['filename'];
        }

        $model->update($id, $data);

        return redirect()->to(site_url('admin/gallery/images'))->with('success', 'Gallery image updated.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new GalleryImageModel();
        $item  = $model->find($id);
        if ($item) {
            safe_unlink_upload('gallery', $item['image']);
            $model->delete($id);
            return redirect()->to(site_url('admin/gallery/images'))->with('success', 'Gallery image deleted.');
        }
        return redirect()->to(site_url('admin/gallery/images'))->with('error', 'Image not found.');
    }
}
