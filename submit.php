<?php
// Receives the visitor form from index.html and saves it in data/visitors.php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

const GUARD = "<?php http_response_code(403); exit; ?>\n";

function out(int $code, array $body): void {
    http_response_code($code);
    echo json_encode($body);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(405, ['ok' => false]);

$raw = file_get_contents('php://input', false, null, 0, 8193);
if ($raw === false || strlen($raw) > 8192) out(413, ['ok' => false]);
$in = json_decode($raw, true);
if (!is_array($in)) out(400, ['ok' => false]);

function clean($v, int $max): string {
    $v = is_scalar($v) ? (string)$v : '';
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v) ?? '';
    return mb_substr(trim($v), 0, $max);
}

$name  = clean($in['name'] ?? '', 100);
$email = clean($in['email'] ?? '', 254);
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) out(422, ['ok' => false]);

$arrival = clean($in['arrival'] ?? '', 10);
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $arrival)) $arrival = '';

$allowed = ['culture', 'nature', 'beach', 'hills'];
$interests = [];
if (isset($in['interests']) && is_array($in['interests'])) {
    foreach ($in['interests'] as $i) {
        if (is_string($i) && in_array($i, $allowed, true)) $interests[] = $i;
    }
}

$rec = [
    'received'  => date('c'),
    'name'      => $name,
    'country'   => clean($in['country'] ?? '', 80),
    'email'     => $email,
    'arrival'   => $arrival,
    'days'      => max(0, min(365, (int)($in['days'] ?? 0))),
    'budget'    => max(0, min(1000000, (int)($in['budget'] ?? 0))),
    'interests' => array_values(array_unique($interests)),
    'message'   => clean($in['message'] ?? '', 500),
];

$dir  = __DIR__ . '/data';
$file = $dir . '/visitors.php';
if (!is_dir($dir) && !mkdir($dir, 0750, true)) out(500, ['ok' => false]);
if (!is_file($file)) file_put_contents($file, GUARD, LOCK_EX);

$line = json_encode($rec, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
if (file_put_contents($file, $line, FILE_APPEND | LOCK_EX) === false) out(500, ['ok' => false]);

out(200, ['ok' => true]);
