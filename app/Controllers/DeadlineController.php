<?php
require_once __DIR__ . '/../Models/Deadline.php';
require_once __DIR__ . '/../Services/CalendarService.php';

class DeadlineController {

    public function store() {
        session_start();

        if ($_SESSION['user']['role'] !== 'dosen') {
            return ["error" => "Unauthorized"];
        }

        $title = $_POST['title'];
        $desc = $_POST['description'];
        $subject = $_POST['subject'];
        $dueDate = $_POST['due_date'];
        $createdBy = $_SESSION['user']['id'];

        // 1. Create event in Google Calendar
        $calendar = new CalendarService();
        $googleEventId = $calendar->createEvent($title, $desc, $subject, $dueDate);

        // 2. Create deadline in local DB
        $deadline = new Deadline();
        $deadline->create($title, $desc, $subject, $dueDate, $googleEventId, $createdBy);

        return ["message" => "Deadline created", "event_id" => $googleEventId];
    }
}
