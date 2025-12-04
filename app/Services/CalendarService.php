<?php

require_once __DIR__ . '/../../vendor/autoload.php';

class CalendarService {

    private $client;
    private $service;
    private $calendarId = 'primary'; // ganti jika pakai kalender dosen

    public function __construct() {

        $this->client = new Google_Client();
        $this->client->setAuthConfig(__DIR__ . '/google_credentials.json'); 
        $this->client->setScopes(Google_Service_Calendar::CALENDAR);

        $this->service = new Google_Service_Calendar($this->client);
    }

    // Menampilkan semua event kalender
    public function listEvents() {
        $events = $this->service->events->listEvents($this->calendarId);
        return $events->getItems();
    }

    // Membuat event kalender
    public function createEvent($title, $description, $due_date) {

        $event = new Google_Service_Calendar_Event([
            'summary' => $title,
            'description' => $description,
            'start' => [
                'date' => $due_date
            ],
            'end' => [
                'date' => $due_date
            ],
        ]);

        $createdEvent = $this->service->events->insert($this->calendarId, $event);

        return $createdEvent->getId(); // return ID Google Calendar
    }

    // Menghapus event kalender berdasarkan ID
    public function deleteEvent($eventId) {
        return $this->service->events->delete($this->calendarId, $eventId);
    }
}
