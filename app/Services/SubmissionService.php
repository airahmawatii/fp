<?php
namespace App\Services;

use App\Models\Database;

class SubmissionService {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function submitTask($studentId, $deadlineId, $file) {

        // Validasi
        if ($file['error'] !== 0) {
            return ['success' => false, 'error' => 'File upload gagal'];
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = time() . '_' . $studentId . '.' . $ext;

        $uploadPath = __DIR__ . '/../../uploads/' . $newName;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return ['success' => false, 'error' => 'Gagal menyimpan file'];
        }

        // Insert ke database
        $stmt = $this->db->prepare("
            INSERT INTO submissions (deadline_id, student_id, file_path, submitted_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->bind_param('iis', $deadlineId, $studentId, $newName);
        $stmt->execute();

        return ['success' => true];
    }
}
