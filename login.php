<?php
// Admin page: first visit = create password, later visits = log in and see visitor details.
declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

const GUARD = "<?php http_response_code(403); exit; ?>\n";
$dir      = __DIR__ . '/data';
$hashFile = $dir . '/admin.php';
$dataFile = $dir . '/visitors.php';
if (!is_dir($dir)) @mkdir($dir, 0750, true);

function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function read_hash(string $f): ?string {
    if (!is_file($f)) return null;
    $lines = file($f, FILE_IGNORE_NEW_LINES);
    $hash = $lines[1] ?? '';
    return $hash !== '' ? $hash : null;
}

function read_rows(string $f): array {
    if (!is_file($f)) return [];
    $rows = [];
    $lines = file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    array_shift($lines); // skip the guard line
    foreach ($lines as $l) {
        $r = json_decode($l, true);
        if (is_array($r)) $rows[] = $r;
    }
    return array_reverse($rows); // newest first
}

function csv_cell($v): string {
    $s = (string)$v;
    if ($s !== '' && strpos("=+-@\t\r", $s[0]) !== false) $s = "'" . $s; // stop spreadsheet formulas
    return $s;
}

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$csrf  = $_SESSION['csrf'];
$error = '';
$hash  = read_hash($hashFile);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Bad request');
    }
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php');
        exit;
    }
    if ($action === 'setup' && $hash === null) {
        $p1 = (string)($_POST['password'] ?? '');
        $p2 = (string)($_POST['password2'] ?? '');
        if (strlen($p1) < 10) {
            $error = 'Use at least 10 characters.';
        } elseif ($p1 !== $p2) {
            $error = 'The two passwords do not match.';
        } else {
            file_put_contents($hashFile, GUARD . password_hash($p1, PASSWORD_DEFAULT) . "\n", LOCK_EX);
            @chmod($hashFile, 0640);
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: login.php');
            exit;
        }
    } elseif ($action === 'login' && $hash !== null) {
        if (password_verify((string)($_POST['password'] ?? ''), $hash)) {
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: login.php');
            exit;
        }
        sleep(1); // slows down password guessing
        $error = 'Wrong password.';
    }
    $hash = read_hash($hashFile);
}

$auth = !empty($_SESSION['auth']) && $hash !== null;

if ($auth && isset($_GET['csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="visitors.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['received', 'name', 'country', 'email', 'arrival', 'days', 'budget', 'interests', 'message']);
    foreach (read_rows($dataFile) as $r) {
        fputcsv($o, array_map('csv_cell', [
            $r['received'] ?? '', $r['name'] ?? '', $r['country'] ?? '', $r['email'] ?? '',
            $r['arrival'] ?? '', $r['days'] ?? '', $r['budget'] ?? '',
            implode('; ', (array)($r['interests'] ?? [])), $r['message'] ?? '',
        ]));
    }
    fclose($o);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Admin – Lanka Wander</title>
<style>
:root{color-scheme:dark}
body{margin:0;background:#0F191D;color:#EAF0F1;font:16px/1.6 system-ui,sans-serif;padding:24px}
.box{max-width:420px;margin:12vh auto;background:#15232A;border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:28px}
.wide{max-width:1100px;margin:0 auto}
h1{font-size:1.4rem;margin:0 0 16px}
label{display:block;margin:14px 0 6px;font-weight:600}
input{width:100%;padding:11px 14px;border:1px solid rgba(255,255,255,.15);border-radius:4px;background:#0F191D;color:inherit;font:inherit}
button,.btn{display:inline-block;margin-top:18px;padding:10px 26px;border:0;border-radius:99px;background:#B5B92F;color:#11190A;font:700 .95rem system-ui;cursor:pointer;text-decoration:none}
.err{color:#F2B65B;font-weight:700}
.bar{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:16px}.bar h1{margin:0 auto 0 0}
.bar form{margin:0}.bar .btn,.bar button{margin:0}
.tw{overflow-x:auto;border:1px solid rgba(255,255,255,.1);border-radius:6px}
table{border-collapse:collapse;width:100%;font-size:.9rem}
th,td{padding:10px 12px;text-align:left;border-bottom:1px solid rgba(255,255,255,.08);vertical-align:top}
th{background:#15232A;white-space:nowrap}
a{color:#B5B92F}
</style>
</head>
<body>
<?php if (!$auth): ?>
  <div class="box">
  <?php if ($hash === null): ?>
    <h1>Create admin password</h1>
    <p>First time setup. Choose a strong password (10+ characters).</p>
    <form method="post" autocomplete="off">
      <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
      <input type="hidden" name="action" value="setup">
      <label for="p1">Password</label><input id="p1" type="password" name="password" required minlength="10" autocomplete="new-password">
      <label for="p2">Repeat password</label><input id="p2" type="password" name="password2" required minlength="10" autocomplete="new-password">
      <?php if ($error): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
      <button type="submit">Save password</button>
    </form>
  <?php else: ?>
    <h1>Admin login</h1>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
      <input type="hidden" name="action" value="login">
      <label for="p">Password</label><input id="p" type="password" name="password" required autocomplete="current-password" autofocus>
      <?php if ($error): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
      <button type="submit">Log in</button>
    </form>
  <?php endif; ?>
  <p><a href="index.html">← Back to site</a></p>
  </div>
<?php else: $rows = read_rows($dataFile); ?>
  <div class="wide">
    <div class="bar">
      <h1>Visitor details (<?= count($rows) ?>)</h1>
      <a class="btn" href="login.php?csv=1">Download CSV</a>
      <a href="index.html">Site</a>
      <form method="post"><input type="hidden" name="csrf" value="<?= h($csrf) ?>"><input type="hidden" name="action" value="logout"><button type="submit">Log out</button></form>
    </div>
    <div class="tw"><table>
      <tr><th>Received</th><th>Name</th><th>Country</th><th>Email</th><th>Arrival</th><th>Days</th><th>Budget</th><th>Interests</th><th>Message</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= h($r['received'] ?? '') ?></td><td><?= h($r['name'] ?? '') ?></td><td><?= h($r['country'] ?? '') ?></td>
          <td><?= h($r['email'] ?? '') ?></td><td><?= h($r['arrival'] ?? '') ?></td><td><?= h($r['days'] ?? '') ?></td>
          <td>$<?= h($r['budget'] ?? '') ?></td><td><?= h(implode(', ', (array)($r['interests'] ?? []))) ?></td><td><?= h($r['message'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="9">No submissions yet.</td></tr><?php endif; ?>
    </table></div>
  </div>
<?php endif; ?>
</body>
</html>
