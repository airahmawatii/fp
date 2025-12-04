<?php
session_start();
require_once "../../app/Controllers/DeadlineController.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$controller = new DeadlineController();
$result = $controller->store();

echo json_encode($result);
