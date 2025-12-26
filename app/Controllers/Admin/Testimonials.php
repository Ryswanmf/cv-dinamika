<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TestimonialModel;

class Testimonials extends BaseController
{
    protected $testimonialModel;

    public function __construct()
    {
        $this->testimonialModel = new TestimonialModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Manage Testimonials',
            'testimonials' => $this->testimonialModel->findAll()
        ];

        return view('admin/layout/header', $data)
            . view('admin/testimonials/index', $data)
            . view('admin/layout/footer');
    }

    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = ['title' => 'Add New Testimonial'];

        return view('admin/layout/header', $data)
            . view('admin/testimonials/create')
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
            'message' => 'required',
            'rating' => 'required|in_list[1,2,3,4,5]',
            'photo' => 'uploaded[photo]|max_size[photo,2048]|is_image[photo]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $photo = $this->request->getFile('photo');
        $photoName = $photo->getRandomName();
        $photo->move('uploads/testimonials', $photoName);

        $data = [
            'name' => $this->request->getPost('name'),
            'position' => $this->request->getPost('position'),
            'message' => $this->request->getPost('message'),
            'rating' => $this->request->getPost('rating'),
            'photo' => $photoName
        ];

        $this->testimonialModel->insert($data);

        return redirect()->to('/admin/testimonials')->with('success', 'Testimonial added successfully!');
    }

    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Edit Testimonial',
            'testimonial' => $this->testimonialModel->find($id)
        ];

        return view('admin/layout/header', $data)
            . view('admin/testimonials/edit', $data)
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
            'message' => 'required',
            'rating' => 'required|in_list[1,2,3,4,5]',
            'photo' => 'max_size[photo,2048]|is_image[photo]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'position' => $this->request->getPost('position'),
            'message' => $this->request->getPost('message'),
            'rating' => $this->request->getPost('rating')
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid()) {
            $testimonial = $this->testimonialModel->find($id);
            if ($testimonial['photo'] && file_exists('uploads/testimonials/' . $testimonial['photo'])) {
                unlink('uploads/testimonials/' . $testimonial['photo']);
            }

            $photoName = $photo->getRandomName();
            $photo->move('uploads/testimonials', $photoName);
            $data['photo'] = $photoName;
        }

        $this->testimonialModel->update($id, $data);

        return redirect()->to('/admin/testimonials')->with('success', 'Testimonial updated successfully!');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $testimonial = $this->testimonialModel->find($id);
        if ($testimonial['photo'] && file_exists('uploads/testimonials/' . $testimonial['photo'])) {
            unlink('uploads/testimonials/' . $testimonial['photo']);
        }

        $this->testimonialModel->delete($id);

        return redirect()->to('/admin/testimonials')->with('success', 'Testimonial deleted successfully!');
    }
}
