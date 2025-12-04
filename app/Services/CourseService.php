<?php
namespace App\Services;

use App\Models\Database;

class CourseService {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllCourses() {
        $result = $this->db->query("SELECT * FROM courses");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
