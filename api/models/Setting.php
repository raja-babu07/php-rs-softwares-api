<?php
class Setting {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Get all settings
    public function getAll() {
        $stmt = $this->db->query("SELECT setting_key, setting_value, setting_type FROM settings");
        $settings = $stmt->fetchAll();
        
        $result = [];
        foreach ($settings as $setting) {
            if ($setting['setting_type'] === 'json') {
                $result[$setting['setting_key']] = json_decode($setting['setting_value'], true);
            } elseif ($setting['setting_type'] === 'number') {
                $result[$setting['setting_key']] = (float)$setting['setting_value'];
            } elseif ($setting['setting_type'] === 'boolean') {
                $result[$setting['setting_key']] = (bool)$setting['setting_value'];
            } else {
                $result[$setting['setting_key']] = $setting['setting_value'];
            }
        }
        
        return $result;
    }

    // Get setting by key
    public function getByKey($key) {
        $stmt = $this->db->prepare("SELECT * FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        return $stmt->fetch();
    }

    // Update setting
    public function update($key, $value) {
        // Determine value type
        $type = 'text';
        
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value);
            $type = 'json';
        } elseif (is_bool($value)) {
            $value = $value ? '1' : '0';
            $type = 'boolean';
        } elseif (is_numeric($value)) {
            $type = 'number';
        }
        
        // Check if setting exists
        $existing = $this->getByKey($key);
        
        if ($existing) {
            // Update existing
            $stmt = $this->db->prepare("
                UPDATE settings 
                SET setting_value = ?, setting_type = ?, updated_at = NOW() 
                WHERE setting_key = ?
            ");
            return $stmt->execute([$value, $type, $key]);
        } else {
            // Insert new
            $stmt = $this->db->prepare("
                INSERT INTO settings (setting_key, setting_value, setting_type) 
                VALUES (?, ?, ?)
            ");
            return $stmt->execute([$key, $value, $type]);
        }
    }

    // Create setting
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO settings (setting_key, setting_value, setting_type) 
            VALUES (?, ?, ?)
        ");
        
        $stmt->execute([
            $data['setting_key'],
            $data['setting_value'],
            $data['setting_type'] ?? 'text'
        ]);

        return $this->db->lastInsertId();
    }

    // Delete setting
    public function delete($key) {
        $stmt = $this->db->prepare("DELETE FROM settings WHERE setting_key = ?");
        return $stmt->execute([$key]);
    }

    // Get multiple settings by keys
    public function getMultiple($keys) {
        if (empty($keys)) {
            return [];
        }
        
        $placeholders = str_repeat('?,', count($keys) - 1) . '?';
        $stmt = $this->db->prepare("
            SELECT setting_key, setting_value, setting_type 
            FROM settings 
            WHERE setting_key IN ($placeholders)
        ");
        $stmt->execute($keys);
        
        $settings = $stmt->fetchAll();
        $result = [];
        
        foreach ($settings as $setting) {
            if ($setting['setting_type'] === 'json') {
                $result[$setting['setting_key']] = json_decode($setting['setting_value'], true);
            } else {
                $result[$setting['setting_key']] = $setting['setting_value'];
            }
        }
        
        return $result;
    }
}
?>