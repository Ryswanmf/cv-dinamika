<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TeamModel;

class Team extends BaseController
{
    protected $teamModel;

    public function __construct()
    {
        $this->teamModel = new TeamModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Manage Team',
            'team' => $this->teamModel->findAll()
        ];

        return view('admin/layout/header', $data)
            . view('admin/team/index', $data)
            . view('admin/layout/footer');
    }

    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = ['title' => 'Add New Team Member'];

        return view('admin/layout/header', $data)
            . view('admin/team/create')
            . view('admin/layout/footer');
    }

    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $validation = \Config\Services::validation();

        $validation->setRules([
            'name' => 'required|min_length[3]',
            'position' => 'required',
            'photo' => 'uploaded[photo]|max_size[photo,2048]|is_image[photo]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $photo = $this->request->getFile('photo');
        $photoName = $photo->getRandomName();
        $photo->move('uploads/team', $photoName);

        $data = [
            'name' => $this->request->getPost('name'),
            'position' => $this->request->getPost('position'),
            'photo' => $photoName,
            'facebook' => $this->request->getPost('facebook'),
            'twitter' => $this->request->getPost('twitter'),
            'instagram' => $this->request->getPost('instagram'),
            'linkedin' => $this->request->getPost('linkedin')
        ];

        $this->teamModel->insert($data);

        return redirect()->to('/admin/team')->with('success', 'Team member added successfully!');
    }

    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Edit Team Member',
            'member' => $this->teamModel->find($id)
        ];

        return view('admin/layout/header', $data)
            . view('admin/team/edit', $data)
            . view('admin/layout/footer');
    }

    public function update($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $validation = \Config\Services::validation();

        $validation->setRules([
            'name' => 'required|min_length[3]',
            'position' => 'required',
            'photo' => 'max_size[photo,2048]|is_image[photo]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'position' => $this->request->getPost('position'),
            'facebook' => $this->request->getPost('facebook'),
            'twitter' => $this->request->getPost('twitter'),
            'instagram' => $this->request->getPost('instagram'),
            'linkedin' => $this->request->getPost('linkedin')
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid()) {
            $member = $this->teamModel->find($id);
            if ($member['photo'] && file_exists('uploads/team/' . $member['photo'])) {
                unlink('uploads/team/' . $member['photo']);
            }

            $photoName = $photo->getRandomName();
            $photo->move('uploads/team', $photoName);
            $data['photo'] = $photoName;
        }

        $this->teamModel->update($id, $data);

        return redirect()->to('/admin/team')->with('success', 'Team member updated successfully!');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $member = $this->teamModel->find($id);
        if ($member['photo'] && file_exists('uploads/team/' . $member['photo'])) {
            unlink('uploads/team/' . $member['photo']);
        }

        $this->teamModel->delete($id);

        return redirect()->to('/admin/team')->with('success', 'Team member deleted successfully!');
    }
}
