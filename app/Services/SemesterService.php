<?php

namespace App\Services;
use App\Models\Database;

class SemesterService
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getActiveSemester()
    {
        $data = $this->db->query("SELECT * FROM semester WHERE is_active=1 LIMIT 1");
        return $data[0] ?? null;
    }
}
