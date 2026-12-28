<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EnquiryModel;
use CodeIgniter\HTTP\RedirectResponse;

class EnquiryController extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $enquiries = $db->table('enquiries e')
            ->select('e.*, p.name AS product_name')
            ->join('products p', 'p.id = e.product_id', 'left')
            ->orderBy('e.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/enquiries', $this->adminData([
            'activeAdmin' => 'enquiries',
            'adminTitle'  => 'Enquiries Inbox',
            'enquiries'   => $enquiries,
        ]));
    }

    public function toggleRead(int $id): RedirectResponse
    {
        $model = new EnquiryModel();
        $row   = $model->find($id);
        if ($row) {
            $model->update($id, ['is_read' => $row['is_read'] ? 0 : 1]);
            return redirect()->to(site_url('admin/enquiries'))->with('success', 'Enquiry status updated.');
        }
        return redirect()->to(site_url('admin/enquiries'))->with('error', 'Enquiry not found.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new EnquiryModel();
        if ($model->find($id)) {
            $model->delete($id);
            return redirect()->to(site_url('admin/enquiries'))->with('success', 'Enquiry deleted.');
        }
        return redirect()->to(site_url('admin/enquiries'))->with('error', 'Enquiry not found.');
    }
}
