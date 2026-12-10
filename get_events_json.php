<?php
// get_events_json.php
header('Content-Type: application/json; charset=utf-8');
require_once 'admin/config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT event_id, event_name, event_date, start_time, venue, description 
          FROM events 
          WHERE status != 'Cancelled' 
          ORDER BY event_date ASC";

$stmt = $db->prepare($query);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$calendar_events = [];
foreach ($events as $event) {
    // Combine date and time for FullCalendar
    $start = $event['event_date'];
    if (!empty($event['start_time'])) {
        $start .= 'T' . $event['start_time'];
    } else {
        $start .= 'T00:00:00';
    }

    $calendar_events[] = [
        'id'    => $event['event_id'],
        'title' => $event['event_name'],
        'start' => $start,
        'url'   => '#', // Optional: you can link to a details page
        'extendedProps' => [
            'venue'       => $event['venue'] ?: 'Venue TBD',
            'description' => $event['description'] ?: 'No description',
            'time'        => $event['start_time'] ? date('g:i A', strtotime($event['start_time'])) : 'Time TBD'
        ]
    ];
}

echo json_encode($calendar_events);
?>