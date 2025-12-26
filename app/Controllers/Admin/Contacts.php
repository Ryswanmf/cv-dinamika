<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;

class Contacts extends BaseController
{
    protected $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactMessageModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Contact Messages',
            'contacts' => $this->contactModel->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('admin/layout/header', $data)
            . view('admin/contacts/index', $data)
            . view('admin/layout/footer');
    }

    public function view($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'View Message',
            'contact' => $this->contactModel->find($id)
        ];

        return view('admin/layout/header', $data)
            . view('admin/contacts/view', $data)
            . view('admin/layout/footer');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $this->contactModel->delete($id);

        return redirect()->to('/admin/contacts')->with('success', 'Message deleted successfully!');
    }
}
