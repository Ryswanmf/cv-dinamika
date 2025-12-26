<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class Services extends BaseController
{
    protected $serviceModel;
    protected $session;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
    }

    private function checkAuth()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'title' => 'Manage Services - Admin Panel',
            'services' => $this->serviceModel->orderBy('order_num', 'ASC')->findAll()
        ];

        return view('admin/layout/header', $data)
            . view('admin/services/index', $data)
            . view('admin/layout/footer');
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'title' => 'Add New Service - Admin Panel',
            'validation' => \Config\Services::validation()
        ];

        return view('admin/layout/header', $data)
            . view('admin/services/create')
            . view('admin/layout/footer');
    }

    public function store()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'title' => 'required|min_length[3]|max_length[200]',
            'description' => 'required',
            'icon' => 'permit_empty|max_length[100]',
            'order_num' => 'permit_empty|numeric',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
            'order_num' => $this->request->getPost('order_num') ?? 0,
            'is_active' => $this->request->getPost('is_active') ?? 1,
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/services', $newName);
            $data['image'] = $newName;
        }

        if ($this->serviceModel->insert($data)) {
            return redirect()->to('/admin/services')->with('success', 'Service berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan service!');
        }
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            return redirect()->to('/admin/services')->with('error', 'Service tidak ditemukan!');
        }

        $data = [
            'title' => 'Edit Service - Admin Panel',
            'service' => $service,
            'validation' => \Config\Services::validation()
        ];

        return view('admin/layout/header', $data)
            . view('admin/services/edit', $data)
            . view('admin/layout/footer');
    }

    public function update($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'title' => 'required|min_length[3]|max_length[200]',
            'description' => 'required',
            'icon' => 'permit_empty|max_length[100]',
            'order_num' => 'permit_empty|numeric',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon'),
            'order_num' => $this->request->getPost('order_num') ?? 0,
            'is_active' => $this->request->getPost('is_active') ?? 1,
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Delete old image
            $oldService = $this->serviceModel->find($id);
            if ($oldService && $oldService['image']) {
                $oldPath = ROOTPATH . 'public/uploads/services/' . $oldService['image'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/services', $newName);
            $data['image'] = $newName;
        }

        if ($this->serviceModel->update($id, $data)) {
            return redirect()->to('/admin/services')->with('success', 'Service berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate service!');
        }
    }

    public function delete($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            return redirect()->to('/admin/services')->with('error', 'Service tidak ditemukan!');
        }

        // Delete image if exists
        if ($service['image']) {
            $imagePath = ROOTPATH . 'public/uploads/services/' . $service['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        if ($this->serviceModel->delete($id)) {
            return redirect()->to('/admin/services')->with('success', 'Service berhasil dihapus!');
        } else {
            return redirect()->to('/admin/services')->with('error', 'Gagal menghapus service!');
        }
    }
}
