<?php
require_once __DIR__ . '/../models/Setting.php';

class SettingController {
    private $settingModel;

    public function __construct() {
        $this->settingModel = new Setting();
    }

    // Public: Get all settings
    public function getAll() {
        $settings = $this->settingModel->getAll();
        Response::success($settings);
    }

    // Admin: Update settings
    public function update() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            Response::error('No data provided for update', 400);
        }

        $updatedCount = 0;
        foreach ($data as $key => $value) {
            if ($this->settingModel->update($key, $value)) {
                $updatedCount++;
            }
        }

        Response::success([
            'updated_count' => $updatedCount,
            'total' => count($data)
        ], 'Settings updated successfully');
    }

    // Admin: Get setting by key
    public function getByKey($key) {
        $setting = $this->settingModel->getByKey($key);
        
        if (!$setting) {
            Response::notFound("Setting '$key' not found");
        }

        Response::success($setting);
    }

    // Admin: Create setting
    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        $required = ['setting_key', 'setting_value'];
        foreach ($required as $field) {
            if (!isset($data[$field])) {
                Response::error("Field '$field' is required", 400);
            }
        }

        $id = $this->settingModel->create($data);
        Response::success(['id' => $id], 'Setting created successfully', 201);
    }

    // Admin: Delete setting
    public function delete($key) {
        $success = $this->settingModel->delete($key);
        
        if ($success) {
            Response::success(null, 'Setting deleted successfully');
        } else {
            Response::error('Failed to delete setting', 500);
        }
    }
}
?>