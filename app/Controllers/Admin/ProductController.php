<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ProductVideoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class ProductController extends BaseController
{
    public function index(): string
    {
        $products = (new ProductModel())
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $imgModel = new ProductImageModel();
        $vidModel = new ProductVideoModel();
        foreach ($products as &$p) {
            $p['image_count'] = $imgModel->where('product_id', $p['id'])->countAllResults();
            $p['video_count'] = $vidModel->where('product_id', $p['id'])->countAllResults();
        }
        unset($p);

        return view('admin/products/index', $this->adminData([
            'activeAdmin' => 'products',
            'adminTitle'  => 'Products',
            'products'    => $products,
        ]));
    }

    public function create(): string
    {
        return view('admin/products/form', $this->adminData([
            'activeAdmin' => 'products',
            'adminTitle'  => 'Add Product',
            'product'     => null,
            'images'      => [],
            'videos'      => [],
        ]));
    }

    public function store(): RedirectResponse
    {
        if (! $this->validateProduct()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverUpload = $this->handleImageUpload($this->request->getFile('cover_image'), 'products/covers', 3072);
        if ($coverUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Cover Image: ' . $coverUpload['error']);
        }
        if (! $coverUpload['filename']) {
            return redirect()->back()->withInput()->with('error', 'Please upload a main cover image for the product.');
        }

        $pdfUpload = $this->handlePdfUpload($this->request->getFile('pdf_file'), 'products/pdfs', 5120);
        if ($pdfUpload['error']) {
            safe_unlink_upload('products/covers', $coverUpload['filename']);
            return redirect()->back()->withInput()->with('error', 'PDF Attachment: ' . $pdfUpload['error']);
        }

        $productModel = new ProductModel();
        $data = $this->collectProductData($productModel, null);
        $data['cover_image'] = $coverUpload['filename'];
        if ($pdfUpload['filename']) {
            $data['pdf_file'] = $pdfUpload['filename'];
        }

        $productId = (int) $productModel->insert($data, true);

        $mediaWarnings = array_merge(
            $this->saveGalleryImages($productId),
            $this->saveProductVideos($productId)
        );

        $msg = 'Product created successfully.';
        if (! empty($mediaWarnings)) {
            return redirect()->to(site_url('admin/products/edit/' . $productId))
                ->with('success', $msg)
                ->with('error', 'Some media items were skipped: ' . implode(' | ', $mediaWarnings));
        }

        return redirect()->to(site_url('admin/products'))->with('success', $msg);
    }

    public function edit(int $id): string
    {
        $product = (new ProductModel())->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        return view('admin/products/form', $this->adminData([
            'activeAdmin' => 'products',
            'adminTitle'  => 'Edit Product: ' . $product['name'],
            'product'     => $product,
            'images'      => (new ProductImageModel())->getByProduct($id),
            'videos'      => (new ProductVideoModel())->getByProduct($id),
        ]));
    }

    public function update(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Product not found.');
        }

        if (! $this->validateProduct()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverUpload = $this->handleImageUpload($this->request->getFile('cover_image'), 'products/covers', 3072);
        if ($coverUpload['error']) {
            return redirect()->back()->withInput()->with('error', 'Cover Image: ' . $coverUpload['error']);
        }

        $pdfUpload = $this->handlePdfUpload($this->request->getFile('pdf_file'), 'products/pdfs', 5120);
        if ($pdfUpload['error']) {
            if ($coverUpload['filename']) {
                safe_unlink_upload('products/covers', $coverUpload['filename']);
            }
            return redirect()->back()->withInput()->with('error', 'PDF Attachment: ' . $pdfUpload['error']);
        }

        $data = $this->collectProductData($productModel, $id);
        if ($coverUpload['filename']) {
            if (! empty($product['cover_image'])) {
                safe_unlink_upload('products/covers', $product['cover_image']);
            }
            $data['cover_image'] = $coverUpload['filename'];
        }
        if ($pdfUpload['filename']) {
            if (! empty($product['pdf_file'])) {
                safe_unlink_upload('products/pdfs', $product['pdf_file']);
            }
            $data['pdf_file'] = $pdfUpload['filename'];
        }

        $productModel->update($id, $data);

        $mediaWarnings = array_merge(
            $this->saveGalleryImages($id),
            $this->saveProductVideos($id)
        );

        if (! empty($mediaWarnings)) {
            return redirect()->to(site_url('admin/products/edit/' . $id))
                ->with('success', 'Product details updated.')
                ->with('error', 'Some media items were skipped: ' . implode(' | ', $mediaWarnings));
        }

        return redirect()->to(site_url('admin/products/edit/' . $id))->with('success', 'Product updated successfully.');
    }

    public function delete(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);
        if (! $product) {
            return redirect()->to(site_url('admin/products'))->with('error', 'Product not found.');
        }

        // Remove all uploaded files belonging strictly to this product
        safe_unlink_upload('products/covers', $product['cover_image']);
        safe_unlink_upload('products/pdfs', $product['pdf_file']);

        $gallery = (new ProductImageModel())->getByProduct($id);
        foreach ($gallery as $img) {
            safe_unlink_upload('products/gallery', $img['image']);
        }

        // FK ON DELETE CASCADE removes child rows in product_images & product_videos
        $productModel->delete($id);

        return redirect()->to(site_url('admin/products'))->with('success', 'Product and all attached files deleted.');
    }

    public function deleteImage(int $imageId): RedirectResponse
    {
        $model = new ProductImageModel();
        $img   = $model->find($imageId);
        if (! $img) {
            return redirect()->back()->with('error', 'Gallery image not found.');
        }
        $productId = (int) $img['product_id'];
        safe_unlink_upload('products/gallery', $img['image']);
        $model->delete($imageId);

        return redirect()->to(site_url('admin/products/edit/' . $productId) . '#prod-media')
            ->with('success', 'Product gallery image removed.');
    }

    public function deleteVideo(int $videoId): RedirectResponse
    {
        $model = new ProductVideoModel();
        $vid   = $model->find($videoId);
        if (! $vid) {
            return redirect()->back()->with('error', 'Product video not found.');
        }
        $productId = (int) $vid['product_id'];
        $model->delete($videoId);

        return redirect()->to(site_url('admin/products/edit/' . $productId) . '#prod-videos')
            ->with('success', 'Product video removed.');
    }

    public function deletePdf(int $productId): RedirectResponse
    {
        $model   = new ProductModel();
        $product = $model->find($productId);
        if (! $product) {
            return redirect()->back()->with('error', 'Product not found.');
        }
        if (! empty($product['pdf_file'])) {
            safe_unlink_upload('products/pdfs', $product['pdf_file']);
            $model->update($productId, ['pdf_file' => null]);
        }

        return redirect()->to(site_url('admin/products/edit/' . $productId) . '#prod-pdf')
            ->with('success', 'PDF attachment removed.');
    }

    private function validateProduct(): bool
    {
        return $this->validate([
            'name'          => 'required|max_length[180]',
            'slug'          => 'permit_empty|max_length[190]',
            'pack_size'     => 'required|max_length[50]',
            'badge_label'   => 'permit_empty|max_length[60]',
            'short_tagline' => 'permit_empty|max_length[220]',
            'description'   => 'permit_empty|max_length[10000]',
            'bottle_scale'  => 'permit_empty|in_list[bottle-scale-sm,bottle-scale-md,bottle-scale-lg,bottle-scale-xl]',
            'pdf_title'     => 'permit_empty|max_length[180]',
            'sort_order'    => 'permit_empty|integer',
        ]);
    }

    private function collectProductData(ProductModel $model, ?int $ignoreId): array
    {
        $name    = trim((string) $this->request->getPost('name'));
        $rawSlug = trim((string) $this->request->getPost('slug'));
        $slug    = $model->makeUniqueSlug($rawSlug !== '' ? $rawSlug : $name, $ignoreId);
        $scale   = (string) ($this->request->getPost('bottle_scale') ?: 'bottle-scale-lg');

        return [
            'name'          => $name,
            'slug'          => $slug,
            'pack_size'     => trim((string) $this->request->getPost('pack_size')),
            'badge_label'   => trim((string) $this->request->getPost('badge_label')),
            'short_tagline' => trim((string) $this->request->getPost('short_tagline')),
            'description'   => trim((string) $this->request->getPost('description')),
            'shelf_life'    => trim((string) $this->request->getPost('shelf_life')),
            'bottle_type'   => trim((string) $this->request->getPost('bottle_type')),
            'purification'  => trim((string) $this->request->getPost('purification')),
            'ingredients'   => trim((string) $this->request->getPost('ingredients')),
            'best_for'      => trim((string) $this->request->getPost('best_for')),
            'case_pack'     => trim((string) $this->request->getPost('case_pack')),
            'mrp'           => trim((string) $this->request->getPost('mrp')),
            'recycle_note'  => trim((string) $this->request->getPost('recycle_note')),
            'sodium_mg'     => trim((string) $this->request->getPost('sodium_mg')),
            'potassium_mg'  => trim((string) $this->request->getPost('potassium_mg')),
            'magnesium_mg'  => trim((string) $this->request->getPost('magnesium_mg')),
            'calcium_mg'    => trim((string) $this->request->getPost('calcium_mg')),
            'bottle_scale'  => $scale,
            'pdf_title'     => trim((string) $this->request->getPost('pdf_title')),
            'is_featured'   => $this->request->getPost('is_featured') ? 1 : 0,
            'sort_order'    => (int) ($this->request->getPost('sort_order') ?: 0),
            'status'        => $this->request->getPost('status') ? 1 : 0,
        ];
    }

    /**
     * @return string[]
     */
    private function saveGalleryImages(int $productId): array
    {
        $warnings = [];
        $files = $this->request->getFileMultiple('gallery_images');
        if (empty($files)) {
            return $warnings;
        }

        $imgModel = new ProductImageModel();
        $order    = $imgModel->where('product_id', $productId)->countAllResults() + 1;
        foreach ($files as $file) {
            if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $res = $this->handleImageUpload($file, 'products/gallery', 3072);
            if ($res['error']) {
                $warnings[] = $file->getClientName() . ': ' . $res['error'];
                continue;
            }
            if ($res['filename']) {
                $imgModel->insert([
                    'product_id' => $productId,
                    'image'      => $res['filename'],
                    'caption'    => '',
                    'sort_order' => $order++,
                ]);
            }
        }
        return $warnings;
    }

    /**
     * @return string[]
     */
    private function saveProductVideos(int $productId): array
    {
        $warnings = [];
        $titles = (array) $this->request->getPost('video_titles');
        $urls   = (array) $this->request->getPost('video_urls');
        if (empty($urls)) {
            return $warnings;
        }

        $vidModel = new ProductVideoModel();
        $order    = $vidModel->where('product_id', $productId)->countAllResults() + 1;

        foreach ($urls as $i => $rawUrl) {
            $url = trim((string) $rawUrl);
            if ($url === '') {
                continue;
            }
            $ytId = extract_youtube_id($url);
            if (! $ytId) {
                $warnings[] = 'Invalid YouTube URL skipped: ' . $url;
                continue;
            }
            $title = trim((string) ($titles[$i] ?? ''));
            if ($title === '') {
                $title = 'Product Video ' . $order;
            }
            $vidModel->insert([
                'product_id'  => $productId,
                'title'       => mb_substr($title, 0, 200),
                'youtube_url' => mb_substr($url, 0, 255),
                'youtube_id'  => $ytId,
                'sort_order'  => $order++,
            ]);
        }
        return $warnings;
    }
}
