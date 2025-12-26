<?php

if (!function_exists('get_setting')) {
    /**
     * Get setting value from database
     * @param string $key Setting key
     * @param string $default Default value if setting not found
     * @return string
     */
    function get_setting($key, $default = '')
    {
        $settingModel = new \App\Models\SettingModel();
        $setting = $settingModel->where('setting_key', $key)->first();
        return $setting ? $setting['setting_value'] : $default;
    }
}

if (!function_exists('get_all_settings')) {
    /**
     * Get all settings as array
     * @return array
     */
    function get_all_settings()
    {
        $settingModel = new \App\Models\SettingModel();
        $settings = $settingModel->findAll();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $setting['setting_value'];
        }
        return $result;
    }
}
