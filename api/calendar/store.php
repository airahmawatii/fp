<?php
session_start();

if ($_SESSION['user']['role'] !== 'dosen') {
    die(json_encode(["error" => "Forbidden"]));
}

require_once "../../app/Services/CalendarService.php";

$cal = new CalendarService();
$event = $cal->createEvent(
    $_POST['title'],
    $_POST['description'],
    $_POST['due_date']
);

echo json_encode(["message" => "Event created", "data" => $event]);
