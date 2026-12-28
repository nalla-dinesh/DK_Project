<?php

namespace App\Controllers;

use App\Models\BranchModel;
use App\Models\EnquiryModel;
use App\Models\ProductModel;
use App\Models\SettingModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    protected $helpers = ['url', 'form', 'site'];

    protected ?array $cachedSettings = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Common data passed to every public frontend view/layout.
     */
    protected function publicData(array $extra = []): array
    {
        if ($this->cachedSettings === null) {
            $this->cachedSettings = (new SettingModel())->getSettings();
        }

        $products = (new ProductModel())->getActive();
        $branches = (new BranchModel())->getActive();
        $firstPdf = null;
        foreach ($products as $p) {
            if (! empty($p['pdf_file'])) {
                $firstPdf = $p['pdf_file'];
                break;
            }
        }

        return array_merge([
            'settings'       => $this->cachedSettings,
            'navProducts'    => $products,
            'footerBranches' => array_slice($branches, 0, 2),
            'brochurePdf'    => $firstPdf,
            'activeNav'      => '',
            'isHomePage'     => false,
            'pageTitle'      => $this->cachedSettings['site_name'] ?? 'SHHIMMERSIP AQUA',
            'metaDesc'       => $this->cachedSettings['description'] ?? '',
        ], $extra);
    }

    /**
     * Common data passed to every authenticated admin view/layout.
     */
    protected function adminData(array $extra = []): array
    {
        if ($this->cachedSettings === null) {
            $this->cachedSettings = (new SettingModel())->getSettings();
        }

        $unreadCount = (new EnquiryModel())->where('is_read', 0)->countAllResults();

        return array_merge([
            'settings'      => $this->cachedSettings,
            'unreadCount'   => $unreadCount,
            'activeAdmin'   => '',
            'adminTitle'    => 'Dashboard',
            'adminName'     => (string) (session()->get('admin_name') ?? 'Admin'),
            'adminEmail'    => (string) (session()->get('admin_email') ?? ''),
        ], $extra);
    }

    /**
     * Strictly validate and store an uploaded image (JPG/PNG/WebP).
     * Returns ['filename' => string, 'error' => null] on success,
     * ['filename' => null, 'error' => null] when no file uploaded,
     * or ['filename' => null, 'error' => string] on validation failure.
     *
     * @return array{filename: ?string, error: ?string}
     */
    protected function handleImageUpload(?UploadedFile $file, string $subDir, int $maxKb = 3072, bool $allowIco = false): array
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }
        if (! $file->isValid() || $file->hasMoved()) {
            return ['filename' => null, 'error' => 'Image upload failed: ' . $file->getErrorString()];
        }
        if ($file->getSize() > $maxKb * 1024) {
            return ['filename' => null, 'error' => 'Image exceeds the maximum size of ' . round($maxKb / 1024, 1) . ' MB.'];
        }

        $ext = strtolower($file->getClientExtension());
        $allowedExt = $allowIco ? ['jpg', 'jpeg', 'png', 'webp', 'ico'] : ['jpg', 'jpeg', 'png', 'webp'];
        if (! in_array($ext, $allowedExt, true)) {
            return ['filename' => null, 'error' => 'Invalid image type. Only JPG, PNG, and WebP images are allowed.'];
        }

        $mime = strtolower((string) $file->getMimeType());
        $mimeMap = [
            'image/jpeg' => 'jpg',
            'image/pjpeg'=> 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if ($allowIco) {
            $mimeMap['image/x-icon'] = 'ico';
            $mimeMap['image/vnd.microsoft.icon'] = 'ico';
        }
        if (! isset($mimeMap[$mime])) {
            return ['filename' => null, 'error' => 'Uploaded file failed MIME-type verification (detected: ' . $mime . ').'];
        }

        $tmp = $file->getTempName();
        if ($mimeMap[$mime] !== 'ico') {
            $info = @getimagesize($tmp);
            if ($info === false || empty($info[0]) || empty($info[1])) {
                return ['filename' => null, 'error' => 'Uploaded file is not a valid image.'];
            }
        }

        $destDir = rtrim(FCPATH . 'uploads/' . trim($subDir, '/'), '/');
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
            @file_put_contents($destDir . '/index.html', '');
        }

        $newName = bin2hex(random_bytes(12)) . '.' . $mimeMap[$mime];
        $file->move($destDir, $newName);

        return ['filename' => $newName, 'error' => null];
    }

    /**
     * Strictly validate and store an uploaded PDF file.
     *
     * @return array{filename: ?string, error: ?string}
     */
    protected function handlePdfUpload(?UploadedFile $file, string $subDir = 'products/pdfs', int $maxKb = 5120): array
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }
        if (! $file->isValid() || $file->hasMoved()) {
            return ['filename' => null, 'error' => 'PDF upload failed: ' . $file->getErrorString()];
        }
        if ($file->getSize() > $maxKb * 1024) {
            return ['filename' => null, 'error' => 'PDF exceeds the maximum size of ' . round($maxKb / 1024, 1) . ' MB.'];
        }
        if (strtolower($file->getClientExtension()) !== 'pdf') {
            return ['filename' => null, 'error' => 'Only .pdf files are allowed for attachments.'];
        }

        $mime = strtolower((string) $file->getMimeType());
        if (! in_array($mime, ['application/pdf', 'application/x-pdf', 'application/octet-stream'], true)) {
            return ['filename' => null, 'error' => 'Uploaded file is not a valid PDF document.'];
        }

        $fh = @fopen($file->getTempName(), 'rb');
        $header = $fh ? fread($fh, 5) : '';
        if ($fh) {
            fclose($fh);
        }
        if ($header !== '%PDF-') {
            return ['filename' => null, 'error' => 'Uploaded file does not have a valid PDF signature (%PDF-).'];
        }

        $destDir = rtrim(FCPATH . 'uploads/' . trim($subDir, '/'), '/');
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
            @file_put_contents($destDir . '/index.html', '');
        }

        $newName = bin2hex(random_bytes(12)) . '.pdf';
        $file->move($destDir, $newName);

        return ['filename' => $newName, 'error' => null];
    }
}
