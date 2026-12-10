<?php
// GET ?in=YYYY-MM-DD&out=YYYY-MM-DD&guests=2[&room=ID]
// Without dates: returns all active rooms. With dates: only rooms free for that stay.
require __DIR__ . '/../includes/functions.php';

$in = $_GET['in'] ?? ''; $out = $_GET['out'] ?? '';
$guests = max(1, (int)($_GET['guests'] ?? 1));
$roomId = isset($_GET['room']) ? (int)$_GET['room'] : null;

try {
    if ($in === '' && $out === '') {
        $rows = db()->query('SELECT * FROM rooms WHERE active=1 ORDER BY price')->fetchAll();
        json_out(['nights' => 0, 'rooms' => array_map('room_json', $rows)]);
    }
    if (!valid_dates($in, $out)) {
        json_out(['error' => 'Choose a check-in date today or later, and a check-out date after it.'], 422);
    }
    $rows = rooms_available($in, $out, $guests, $roomId);
    json_out(['nights' => nights($in, $out), 'rooms' => array_map('room_json', $rows)]);
} catch (Throwable $ex) {
    json_out(['error' => 'Server error. Please try again.'], 500);
}
