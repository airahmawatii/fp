<?php
require_once "../../app/Services/CalendarService.php";

$cal = new CalendarService();
$events = $cal->listEvents();

header("Content-Type: application/json");
echo json_encode($events);
