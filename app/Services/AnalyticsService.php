<?php

namespace App\Services;
use App\Models\Database;

class AnalyticsService
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function totalUser()
    {
        return $this->db->query("SELECT COUNT(*) AS total FROM users")[0]['total'];
    }

    public function totalDosen()
    {
        return $this->db->query("SELECT COUNT(*) AS total FROM users WHERE role='dosen'")[0]['total'];
    }

    public function totalMahasiswa()
    {
        return $this->db->query("SELECT COUNT(*) AS total FROM users WHERE role='mahasiswa'")[0]['total'];
    }
}
