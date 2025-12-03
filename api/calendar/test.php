<?php
require_once "../../app/Services/CalendarService.php";

$cal = new CalendarService();
$data = $cal->listEvents();

echo "<pre>";
print_r($data);
