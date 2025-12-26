<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper(['form', 'url']);
    }

    public function index()
    {
        // Check if user is logged in
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        // Get statistics
        $data = [
            'title' => 'Dashboard - Admin Panel',
            'total_services' => model('App\Models\ServiceModel')->countAll(),
            'total_projects' => model('App\Models\ProjectModel')->countAll(),
            'total_team' => model('App\Models\TeamModel')->countAll(),
            'total_testimonials' => model('App\Models\TestimonialModel')->countAll(),
            'total_messages' => model('App\Models\ContactMessageModel')->countAllResults(),
        ];

        return view('admin/layout/header', $data)
            . view('admin/dashboard', $data)
            . view('admin/layout/footer');
    }
}
