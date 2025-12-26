<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/admin/login');
        }

        $data = [
            'title' => 'Website Settings',
            'settings' => $this->getSettingsArray()
        ];

        return view('admin/layout/header', $data)
            . view('admin/settings/index', $data)
            . view('admin/layout/footer');
    }

    public function update()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/admin/login');
        }

        $settings = [
            'site_name' => $this->request->getPost('site_name'),
            'site_tagline' => $this->request->getPost('site_tagline'),
            'site_description' => $this->request->getPost('site_description'),
            'contact_email' => $this->request->getPost('contact_email'),
            'contact_phone' => $this->request->getPost('contact_phone'),
            'contact_address' => $this->request->getPost('contact_address'),
            'facebook_url' => $this->request->getPost('facebook_url'),
            'twitter_url' => $this->request->getPost('twitter_url'),
            'instagram_url' => $this->request->getPost('instagram_url'),
            'linkedin_url' => $this->request->getPost('linkedin_url'),
            'youtube_url' => $this->request->getPost('youtube_url'),
            'about_us' => $this->request->getPost('about_us'),
            'footer_text' => $this->request->getPost('footer_text'),
        ];

        // Handle logo upload
        $logo = $this->request->getFile('site_logo');
        if ($logo && $logo->isValid()) {
            $logoName = $logo->getRandomName();
            $logo->move('uploads/settings', $logoName);
            $settings['site_logo'] = $logoName;
            
            // Delete old logo
            $oldLogo = $this->getSetting('site_logo');
            if ($oldLogo && file_exists('uploads/settings/' . $oldLogo)) {
                unlink('uploads/settings/' . $oldLogo);
            }
        }

        // Update each setting
        foreach ($settings as $key => $value) {
            if ($value !== null) {
                $existing = $this->settingModel->where('setting_key', $key)->first();
                if ($existing) {
                    $this->settingModel->update($existing['id'], ['setting_value' => $value]);
                } else {
                    $this->settingModel->insert([
                        'setting_key' => $key,
                        'setting_value' => $value
                    ]);
                }
            }
        }

        return redirect()->to('/admin/settings')->with('success', 'Settings updated successfully!');
    }

    private function getSettingsArray()
    {
        $settings = $this->settingModel->findAll();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $setting['setting_value'];
        }
        return $result;
    }

    private function getSetting($key)
    {
        $setting = $this->settingModel->where('setting_key', $key)->first();
        return $setting ? $setting['setting_value'] : '';
    }
}
