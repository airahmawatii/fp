<?php
require_once __DIR__ . '/../app/init.php';

use App\Services\AuthService;
use App\Services\DeadlineService;
use App\Services\CourseService;

$auth = new AuthService();

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['user_role'] !== 'dosen' && $_SESSION['user_role'] !== 'admin') {
    die("Akses ditolak. Hanya dosen/admin.");
}

$deadlineService = new DeadlineService();
$courseService   = new CourseService();

$courses = $courseService->getAllCourses();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = $_POST['course_id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['deadline_date'];
    $priority = $_POST['priority'];

    $created = $deadlineService->createDeadline(
        $courseId,
        $title,
        $desc,
        $date,
        $priority,
        $_SESSION['user_id']
    );

    if ($created) {
        $success = "Tugas berhasil dibuat!";
    } else {
        $error = "Gagal membuat tugas.";
    }
}

include __DIR__ . '/../app/views/create_deadline_view.php';
