<?php
require_once __DIR__ . '/../Core/Database.php';

class Deadline {

    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function create($title, $description, $subject, $due_date, $eventId, $created_by) {
        $sql = "INSERT INTO deadlines (title, description, subject, due_date, google_event_id, created_by)
                VALUES (?, ?, ?, ?, ?, ?)";

        return $this->db->query(
            $sql,
            [$title, $description, $subject, $due_date, $eventId, $created_by],
            "sssssi"
        );
    }
}
