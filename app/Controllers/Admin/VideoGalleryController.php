<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryVideoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class VideoGalleryController extends BaseController
{
    public function index(): string
    {
        $videos = (new GalleryVideoModel())
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/gallery/videos_index', $this->adminData([
            'activeAdmin' => 'gallery_videos',
            'adminTitle'  => 'Video Gallery (YouTube)',
            'videos'      => $videos,
        ]));
    }

    public function create(): string
    {
        return view('admin/gallery/video_form', $this->adminData([
            'activeAdmin' => 'gallery_videos',
            'adminTitle'  => 'Add YouTube Video',
            'item'        => null,
        ]));
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'title'       => 'required|max_length[200]',
            'youtube_url' => 'required|max_length[255]',
            'description' => 'permit_empty|max_length[1000]',
            'duration'    => 'permit_empty|max_length[20]',
            'sort_order'  => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ytUrl = trim((string) $this->request->getPost('youtube_url'));
        $ytId  = extract_youtube_id($ytUrl);
        if (! $ytId) {
            return redirect()->back()->withInput()->with('error', 'Please enter a valid YouTube video URL (youtube.com/watch?v=... or youtu.be/...).');
        }

        $thumbUpload = $this->handleImageUpload($this->request->getFile('thumbnail'), 'videos', 2048);
        if ($thumbUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Thumbnail: ' . $thumbUpload['error']);
        }

        (new GalleryVideoModel())->insert([
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'youtube_url' => $ytUrl,
            'youtube_id'  => $ytId,
            'thumbnail'   => $thumbUpload['filename'],
            'duration'    => trim((string) $this->request->getPost('duration')),
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?: 0),
            'status'      => $this->request->getPost('status') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/gallery/videos'))->with('success', 'YouTube video added.');
    }

    public function edit(int $id): string
    {
        $item = (new GalleryVideoModel())->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Video not found.');
        }

        return view('admin/gallery/video_form', $this->adminData([
            'activeAdmin' => 'gallery_videos',
            'adminTitle'  => 'Edit YouTube Video',
            'item'        => $item,
        ]));
    }

    public function update(int $id): RedirectResponse
    {
        $model = new GalleryVideoModel();
        $item  = $model->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Video not found.');
        }

        $rules = [
            'title'       => 'required|max_length[200]',
            'youtube_url' => 'required|max_length[255]',
            'description' => 'permit_empty|max_length[1000]',
            'duration'    => 'permit_empty|max_length[20]',
            'sort_order'  => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ytUrl = trim((string) $this->request->getPost('youtube_url'));
        $ytId  = extract_youtube_id($ytUrl);
        if (! $ytId) {
            return redirect()->back()->withInput()->with('error', 'Please enter a valid YouTube video URL.');
        }

        $thumbUpload = $this->handleImageUpload($this->request->getFile('thumbnail'), 'videos', 2048);
        if ($thumbUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Thumbnail: ' . $thumbUpload['error']);
        }

        $data = [
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'youtube_url' => $ytUrl,
            'youtube_id'  => $ytId,
            'duration'    => trim((string) $this->request->getPost('duration')),
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?: 0),
            'status'      => $this->request->getPost('status') ? 1 : 0,
        ];

        if ($thumbUpload['filename']) {
            if (! empty($item['thumbnail'])) {
                safe_unlink_upload('videos', $item['thumbnail']);
            }
            $data['thumbnail'] = $thumbUpload['filename'];
        } elseif ($this->request->getPost('remove_thumbnail') && ! empty($item['thumbnail'])) {
            safe_unlink_upload('videos', $item['thumbnail']);
            $data['thumbnail'] = null;
        }

        $model->update($id, $data);

        return redirect()->to(site_url('admin/gallery/videos'))->with('success', 'YouTube video updated.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new GalleryVideoModel();
        $item  = $model->find($id);
        if ($item) {
            if (! empty($item['thumbnail'])) {
                safe_unlink_upload('videos', $item['thumbnail']);
            }
            $model->delete($id);
            return redirect()->to(site_url('admin/gallery/videos'))->with('success', 'Video deleted.');
        }
        return redirect()->to(site_url('admin/gallery/videos'))->with('error', 'Video not found.');
    }
}
