<?php
session_start();

require_once "../../app/init.php";

use App\Services\AnalyticsService;
use App\Services\DeadlineService;
use App\Services\SemesterService;

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Load services
$analytics = new AnalyticsService();
$deadline  = new DeadlineService();
$semester  = new SemesterService();

// Ambil data
$totalUser      = $analytics->totalUser();
$totalDosen     = $analytics->totalDosen();
$totalMahasiswa = $analytics->totalMahasiswa();
$totalDeadline  = $deadline->countActiveDeadline();

$semesterAktif = $semester->getActiveSemester();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include "components/sidebar.php"; ?>

<div class="main">

    <?php include "components/topbar.php"; ?>

    <div class="content">

        <h1>Dashboard Admin</h1>

        <div class="cards">
            <div class="card"><h3><?= $totalUser ?></h3><p>Total User</p></div>
            <div class="card"><h3><?= $totalDosen ?></h3><p>Dosen Aktif</p></div>
            <div class="card"><h3><?= $totalMahasiswa ?></h3><p>Mahasiswa</p></div>
            <div class="card"><h3><?= $totalDeadline ?></h3><p>Deadline Aktif</p></div>
        </div>

        <h2>Quick Actions</h2>

        <div class="actions">
            <a href="tambah_user.php" class="btn">Tambah User</a>
            <a href="tambah_mk.php" class="btn">Tambah Mata Kuliah</a>
            <a href="atur_semester.php" class="btn">Atur Semester</a>
            <a href="laporan.php" class="btn">Generate Laporan</a>
            <a href="pengumuman.php" class="btn">Kirim Pengumuman</a>
        </div>

    </div>

</div>

</body>
</html>
