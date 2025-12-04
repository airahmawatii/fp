<?php
require_once __DIR__ . '/../app/init.php';

use App\Services\AuthService;
use App\Services\DeadlineService;
use App\Services\SubmissionService;

$auth = new AuthService();

if(!$auth->isLoggedIn() || $_SESSION['user_role'] !== 'mahasiswa') {
    header("Location: login.php");
    exit;
}

$deadlineId = $_GET['id'] ?? null;

$deadlineService = new DeadlineService();
$submissionService = new SubmissionService();

$deadline = $deadlineService->find($deadlineId);

if (!$deadline) {
    die("Deadline tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $result = $submissionService->submitTask(
        $_SESSION['user_id'],
        $deadlineId,
        $_FILES['file_upload']
    );

    if ($result['success']) {
        header("Location: dashboard.php?success=1");
        exit;
    } else {
        $error = $result['error'];
    }
}

include __DIR__ . '/../app/views/submit_view.php';
