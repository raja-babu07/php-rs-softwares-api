<?php
class Content {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getByPage($pageName) {
        $stmt = $this->db->prepare("
            SELECT section_name, content_type, content, image_url 
            FROM content 
            WHERE page_name = ? AND is_active = 1 
            ORDER BY display_order
        ");
        $stmt->execute([$pageName]);
        $sections = $stmt->fetchAll();

        $result = [];
        foreach ($sections as $section) {
            if ($section['content_type'] === 'json') {
                $result[$section['section_name']] = json_decode($section['content'], true);
            } else {
                $result[$section['section_name']] = $section['content'];
            }
        }

        return $result;
    }

    public function getSection($pageName, $sectionName) {
        $stmt = $this->db->prepare("
            SELECT content_type, content, image_url 
            FROM content 
            WHERE page_name = ? AND section_name = ? AND is_active = 1
        ");
        $stmt->execute([$pageName, $sectionName]);
        return $stmt->fetch();
    }

    public function getAll() {
        $stmt = $this->db->query("
            SELECT * FROM content 
            ORDER BY page_name, display_order
        ");
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO content 
            (page_name, section_name, content_type, content, image_url, display_order, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $content = $data['content_type'] === 'json' ? json_encode($data['content']) : $data['content'];
        
        $stmt->execute([
            $data['page_name'],
            $data['section_name'],
            $data['content_type'],
            $content,
            $data['image_url'] ?? '',
            $data['display_order'] ?? 0,
            $data['is_active'] ?? 1
        ]);

        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $updates = [];
        $params = [];

        foreach ($data as $key => $value) {
            if ($key === 'content' && isset($data['content_type']) && $data['content_type'] === 'json') {
                $value = json_encode($value);
            }
            $updates[] = "$key = ?";
            $params[] = $value;
        }

        $params[] = $id;
        $query = "UPDATE content SET " . implode(', ', $updates) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM content WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>