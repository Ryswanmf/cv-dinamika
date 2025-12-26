<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjectModel;

class Projects extends BaseController
{
    protected $projectModel;

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Manage Projects',
            'projects' => $this->projectModel->findAll()
        ];

        return view('admin/layout/header', $data)
            . view('admin/projects/index', $data)
            . view('admin/layout/footer');
    }

    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = ['title' => 'Add New Project'];

        return view('admin/layout/header', $data)
            . view('admin/projects/create')
            . view('admin/layout/footer');
    }

    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $validation = \Config\Services::validation();

        $validation->setRules([
            'title' => 'required|min_length[3]',
            'category' => 'required',
            'description' => 'required',
            'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $image = $this->request->getFile('image');
        $imageName = $image->getRandomName();
        $image->move('uploads/projects', $imageName);

        $data = [
            'title' => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'description' => $this->request->getPost('description'),
            'image' => $imageName
        ];

        $this->projectModel->insert($data);

        return redirect()->to('/admin/projects')->with('success', 'Project added successfully!');
    }

    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Edit Project',
            'project' => $this->projectModel->find($id)
        ];

        return view('admin/layout/header', $data)
            . view('admin/projects/edit', $data)
            . view('admin/layout/footer');
    }

    public function update($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $validation = \Config\Services::validation();

        $validation->setRules([
            'title' => 'required|min_length[3]',
            'category' => 'required',
            'description' => 'required',
            'image' => 'max_size[image,2048]|is_image[image]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'description' => $this->request->getPost('description')
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid()) {
            $project = $this->projectModel->find($id);
            if ($project['image'] && file_exists('uploads/projects/' . $project['image'])) {
                unlink('uploads/projects/' . $project['image']);
            }

            $imageName = $image->getRandomName();
            $image->move('uploads/projects', $imageName);
            $data['image'] = $imageName;
        }

        $this->projectModel->update($id, $data);

        return redirect()->to('/admin/projects')->with('success', 'Project updated successfully!');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $project = $this->projectModel->find($id);
        if ($project['image'] && file_exists('uploads/projects/' . $project['image'])) {
            unlink('uploads/projects/' . $project['image']);
        }

        $this->projectModel->delete($id);

        return redirect()->to('/admin/projects')->with('success', 'Project deleted successfully!');
    }
}
