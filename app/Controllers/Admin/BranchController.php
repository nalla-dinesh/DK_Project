<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BranchModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class BranchController extends BaseController
{
    public function create(): string
    {
        return view('admin/branch_form', $this->adminData([
            'activeAdmin' => 'settings',
            'adminTitle'  => 'Add Branch / Location',
            'branch'      => null,
        ]));
    }

    public function store(): RedirectResponse
    {
        if (! $this->validateBranch()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new BranchModel();
        $data  = $this->collectBranchData();
        if ($data['is_primary'] === 1) {
            $model->builder()->where('id >', 0)->update(['is_primary' => 0]);
        }
        $model->insert($data);

        return redirect()->to(site_url('admin/settings') . '#branches-tab-pane')
            ->with('success', 'Branch added successfully.');
    }

    public function edit(int $id): string
    {
        $branch = (new BranchModel())->find($id);
        if (! $branch) {
            throw PageNotFoundException::forPageNotFound('Branch not found.');
        }

        return view('admin/branch_form', $this->adminData([
            'activeAdmin' => 'settings',
            'adminTitle'  => 'Edit Branch',
            'branch'      => $branch,
        ]));
    }

    public function update(int $id): RedirectResponse
    {
        $model  = new BranchModel();
        $branch = $model->find($id);
        if (! $branch) {
            throw PageNotFoundException::forPageNotFound('Branch not found.');
        }

        if (! $this->validateBranch()) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->collectBranchData();
        if ($data['is_primary'] === 1) {
            $model->builder()->where('id !=', $id)->update(['is_primary' => 0]);
        }
        $model->update($id, $data);

        return redirect()->to(site_url('admin/settings') . '#branches-tab-pane')
            ->with('success', 'Branch updated successfully.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new BranchModel();
        if ($model->find($id)) {
            $model->delete($id);
            return redirect()->to(site_url('admin/settings') . '#branches-tab-pane')
                ->with('success', 'Branch deleted.');
        }
        return redirect()->to(site_url('admin/settings') . '#branches-tab-pane')
            ->with('error', 'Branch not found.');
    }

    private function validateBranch(): bool
    {
        return $this->validate([
            'title'         => 'required|max_length[150]',
            'label_badge'   => 'permit_empty|max_length[60]',
            'address'       => 'required|max_length[1000]',
            'city'          => 'permit_empty|max_length[100]',
            'state'         => 'permit_empty|max_length[100]',
            'pincode'       => 'permit_empty|max_length[20]',
            'phone'         => 'permit_empty|max_length[60]',
            'email'         => 'permit_empty|valid_email|max_length[150]',
            'map_embed_url' => 'permit_empty|valid_url_strict[https]|max_length[2000]',
            'map_query'     => 'permit_empty|max_length[255]',
            'sort_order'    => 'permit_empty|integer',
        ]);
    }

    private function collectBranchData(): array
    {
        $embed = trim((string) $this->request->getPost('map_embed_url'));
        if ($embed !== '' && ! preg_match('/^https:\/\/www\.google\.com\/maps\/embed/i', $embed)) {
            $embed = '';
        }

        $city    = trim((string) $this->request->getPost('city'));
        $state   = trim((string) ($this->request->getPost('state') ?: 'Maharashtra'));
        $pincode = trim((string) $this->request->getPost('pincode'));
        $query   = trim((string) $this->request->getPost('map_query'));
        if ($query === '') {
            $query = trim("$city $state $pincode");
        }

        return [
            'title'         => trim((string) $this->request->getPost('title')),
            'label_badge'   => trim((string) ($this->request->getPost('label_badge') ?: 'Branch')),
            'address'       => trim((string) $this->request->getPost('address')),
            'city'          => $city,
            'state'         => $state,
            'pincode'       => $pincode,
            'phone'         => trim((string) $this->request->getPost('phone')),
            'email'         => trim((string) $this->request->getPost('email')),
            'map_embed_url' => $embed,
            'map_query'     => $query,
            'is_primary'    => $this->request->getPost('is_primary') ? 1 : 0,
            'sort_order'    => (int) ($this->request->getPost('sort_order') ?: 0),
            'status'        => $this->request->getPost('status') ? 1 : 0,
        ];
    }
}
