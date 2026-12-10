<?php
require_once __DIR__ . '/../config/database.php';
date_default_timezone_set('Asia/Manila');
if (session_status() === PHP_SESSION_NONE) session_start();

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function peso($n): string { return '₱' . number_format((float)$n); }

function valid_dates(string $in, string $out): bool {
    $a = DateTime::createFromFormat('Y-m-d', $in);
    $b = DateTime::createFromFormat('Y-m-d', $out);
    return $a && $b && $a->format('Y-m-d') === $in && $b->format('Y-m-d') === $out
        && $in >= date('Y-m-d') && $out > $in;
}
function nights(string $in, string $out): int { return (new DateTime($in))->diff(new DateTime($out))->days; }

function json_out(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_ok(): bool { return hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? ''); }

/** Active rooms that fit the group and have no confirmed booking overlapping the dates. */
function rooms_available(string $in, string $out, int $guests, ?int $roomId = null): array {
    $sql = "SELECT * FROM rooms WHERE active=1 AND capacity >= :g
            AND id NOT IN (SELECT room_id FROM bookings
                           WHERE status='confirmed' AND check_in < :out AND check_out > :in)";
    $p = [':g' => $guests, ':in' => $in, ':out' => $out];
    if ($roomId) { $sql .= ' AND id = :id'; $p[':id'] = $roomId; }
    $st = db()->prepare($sql . ' ORDER BY price');
    $st->execute($p);
    return $st->fetchAll();
}

/** Shape a room row for the frontend. */
function room_json(array $r): array {
    return [
        'id' => (int)$r['id'], 'number' => $r['number'], 'type' => $r['type'],
        'capacity' => (int)$r['capacity'], 'price' => (float)$r['price'], 'size' => (int)$r['size'],
        'tone' => $r['tone'], 'tags' => array_values(array_filter(array_map('trim', explode(',', $r['tags'])))),
    ];
}
