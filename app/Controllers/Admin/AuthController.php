<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\SettingModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        return view('admin/login', [
            'settings' => (new SettingModel())->getSettings(),
        ]);
    }

    public function attemptLogin(): RedirectResponse
    {
        $throttler = service('throttler');
        if ($throttler && $throttler->check(md5('admin_login_' . $this->request->getIPAddress()), 15, 300) === false) {
            return redirect()->back()->withInput()->with('error', 'Too many login attempts. Please try again in 5 minutes.');
        }

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[4]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please enter a valid email address and password.');
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel->where('email', $email)->first();

        if (! $admin || ! password_verify($password, $admin['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        session()->regenerate(true);
        session()->set([
            'admin_logged_in' => true,
            'admin_id'        => (int) $admin['id'],
            'admin_name'      => $admin['name'],
            'admin_email'     => $admin['email'],
        ]);

        $adminModel->update($admin['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        return redirect()->to(site_url('admin/dashboard'))->with('success', 'Welcome back, ' . $admin['name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        session()->remove(['admin_logged_in', 'admin_id', 'admin_name', 'admin_email']);
        session()->regenerate(true);
        return redirect()->to(site_url('admin/login'))->with('success', 'You have been signed out.');
    }

    public function passwordForm(): string
    {
        return view('admin/password', $this->adminData([
            'activeAdmin' => 'password',
            'adminTitle'  => 'Change Password',
        ]));
    }

    public function updatePassword(): RedirectResponse
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]|max_length[72]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $adminModel = new AdminModel();
        $admin = $adminModel->find((int) session()->get('admin_id'));
        if (! $admin || ! password_verify((string) $this->request->getPost('current_password'), $admin['password_hash'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $adminModel->update($admin['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);
        session()->regenerate(true);

        return redirect()->to(site_url('admin/password'))->with('success', 'Password updated successfully.');
    }
}
