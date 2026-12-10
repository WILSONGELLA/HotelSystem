<?php
// POST JSON: {room, in, out, guests, guest, email, phone}
require __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
    json_out(['error' => 'Invalid request.'], 400);
}
$d = json_decode(file_get_contents('php://input'), true) ?: [];
$roomId = (int)($d['room'] ?? 0);
$in = (string)($d['in'] ?? ''); $out = (string)($d['out'] ?? '');
$guests = (int)($d['guests'] ?? 0);
$name = trim((string)($d['guest'] ?? '')); $email = trim((string)($d['email'] ?? '')); $phone = trim((string)($d['phone'] ?? ''));

if (!valid_dates($in, $out)) json_out(['error' => 'Choose valid dates.'], 422);
if ($guests < 1 || $name === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_out(['error' => 'Enter your name, a valid email and a phone number.'], 422);
}
if (mb_strlen($name) > 120 || mb_strlen($phone) > 40) json_out(['error' => 'Name or phone is too long.'], 422);

$pdo = db();
try {
    $pdo->beginTransaction();
    // Lock the room row so two guests cannot book the same room at the same moment.
    $st = $pdo->prepare('SELECT * FROM rooms WHERE id=? AND active=1 FOR UPDATE');
    $st->execute([$roomId]);
    $room = $st->fetch();
    if (!$room || $room['capacity'] < $guests) { $pdo->rollBack(); json_out(['error' => 'That room cannot take this many guests.'], 422); }

    $st = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE room_id=? AND status='confirmed' AND check_in < ? AND check_out > ?");
    $st->execute([$roomId, $out, $in]);
    if ($st->fetchColumn() > 0) { $pdo->rollBack(); json_out(['error' => 'Sorry, that room was just booked for those dates. Pick another room.'], 409); }

    $total = $room['price'] * nights($in, $out);
    $ref = 'HP-' . strtoupper(bin2hex(random_bytes(3)));
    $pdo->prepare('INSERT INTO bookings (ref,room_id,guest_name,email,phone,check_in,check_out,guests,total) VALUES (?,?,?,?,?,?,?,?,?)')
        ->execute([$ref, $roomId, $name, $email, $phone, $in, $out, $guests, $total]);
    $pdo->commit();
    $_SESSION['last_booking'] = $ref;
    json_out(['ok' => true, 'ref' => $ref]);
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    json_out(['error' => 'Server error. Please try again.'], 500);
}
