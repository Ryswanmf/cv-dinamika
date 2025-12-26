<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\ProjectModel;
use App\Models\TeamModel;
use App\Models\TestimonialModel;
use App\Models\ContactMessageModel;

class Home extends BaseController
{
    protected $serviceModel;
    protected $projectModel;
    protected $teamModel;
    protected $testimonialModel;
    protected $contactModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->projectModel = new ProjectModel();
        $this->teamModel = new TeamModel();
        $this->testimonialModel = new TestimonialModel();
        $this->contactModel = new ContactMessageModel();
    }

    public function index(): string
    {
        $data = [
            'title' => 'Harmony Decor - Interior Design',
            'activeMenu' => 'home',
            'services' => $this->serviceModel->findAll(6), // 6 services for homepage
            'projects' => $this->projectModel->findAll(6), // 6 projects for homepage
            'testimonials' => $this->testimonialModel->findAll()
        ];

        return view('layout/header', $data)
            . view('pages/home', $data)
            . view('layout/footer');
    }

    public function about()
    {
        $data = [
            'title' => 'About Us - Harmony Decor',
            'activeMenu' => 'about',
            'team' => $this->teamModel->findAll()
        ];

        return view('layout/header', $data)
            . view('pages/about', $data)
            . view('layout/footer');
    }

    public function service()
    {
        $data = [
            'title' => 'Our Services - Harmony Decor',
            'activeMenu' => 'service',
            'services' => $this->serviceModel->findAll(),
            'testimonials' => $this->testimonialModel->findAll()
        ];

        return view('layout/header', $data)
            . view('pages/service', $data)
            . view('layout/footer');
    }

    public function project()
    {
        $data = [
            'title' => 'Our Projects - Harmony Decor',
            'activeMenu' => 'project',
            'projects' => $this->projectModel->findAll()
        ];

        return view('layout/header', $data)
            . view('pages/project', $data)
            . view('layout/footer');
    }

    public function contact()
    {
        $data = [
            'title' => 'Contact Us - Harmony Decor',
            'activeMenu' => 'contact'
        ];

        return view('layout/header', $data)
            . view('pages/contact', $data)
            . view('layout/footer');
    }

    public function contactSubmit()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'subject' => 'required|min_length[3]',
            'message' => 'required|min_length[10]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message')
        ];

        if ($this->contactModel->insert($data)) {
            return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully.');
        } else {
            return redirect()->back()->withInput()->with('errors', ['Failed to send message. Please try again.']);
        }
    }

    public function team()
    {
        $data = [
            'title' => 'Our Team - Harmony Decor',
            'activeMenu' => 'team',
            'team' => $this->teamModel->findAll()
        ];

        return view('layout/header', $data)
            . view('pages/team', $data)
            . view('layout/footer');
    }

    public function feature()
    {
        $data = [
            'title' => 'Features - Harmony Decor',
            'activeMenu' => 'feature',
            'testimonials' => $this->testimonialModel->findAll()
        ];

        return view('layout/header', $data)
            . view('pages/feature', $data)
            . view('layout/footer');
    }

    public function testimonial()
    {
        $data = [
            'title' => 'Testimonials - Harmony Decor',
            'activeMenu' => 'testimonial',
            'testimonials' => $this->testimonialModel->findAll()
        ];

        return view('layout/header', $data)
            . view('pages/testimonial', $data)
            . view('layout/footer');
    }
}
