<?php
namespace App\Services;

use App\Models\Database;

class DeadlineService {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createDeadline($courseId, $title, $desc, $deadlineDate, $priority, $creatorId) {
        $stmt = $this->db->prepare("
            INSERT INTO deadlines (course_id, title, description, deadline_date, priority, created_by)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("isssii", 
            $courseId, 
            $title, 
            $desc, 
            $deadlineDate, 
            $priority, 
            $creatorId
        );

        return $stmt->execute();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM deadlines WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
