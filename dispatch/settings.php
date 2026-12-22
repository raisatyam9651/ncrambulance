<?php
/** Password, logged-in devices, where the data is kept, backup download, log out. */
require __DIR__ . '/_lib.php';

if (dp_dir() === '') dp_fail('Setup problem: the website cannot create a folder to keep driver details in.');
dp_require_login();

$msg = ''; $bad = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    dp_check_csrf();
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'password') {
        $cur = (string) ($_POST['current'] ?? '');
        $new = (string) ($_POST['new'] ?? '');
        if (!password_verify($cur, dp_password_hash())) $bad = 'The current password is not right.';
        elseif (strlen($new) < 8) $bad = 'Use at least 8 characters for the new password.';
        elseif ($new !== (string) ($_POST['again'] ?? '')) $bad = 'The two new passwords are not the same.';
        else {
            $hash = password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]);
            dp_update('auth.json', fn($a) => ['hash' => $hash, 'changed' => date('Y-m-d H:i')]);
            dp_end_sessions(true);
            $msg = 'Password changed. Other phones and computers have been logged out.';
        }
    } elseif ($action === 'others') {
        dp_end_sessions(true);
        $msg = 'Logged out everywhere else.';
    }
}

$drivers  = dp_drivers();
$sessions = array_filter(dp_read('sessions.json'), fn($r) => ($r['exp'] ?? 0) >= time());
$backups  = glob(dp_path('backups') . '/drivers-*.json') ?: [];
rsort($backups);
$kind = $GLOBALS['dp_dir_kind'] ?? '';
$auth = dp_read('auth.json');

dp_start('Settings', 'settings');
?>
<h1>Settings</h1>
<?php if ($msg): ?><p class="msg ok"><?= h($msg) ?></p><?php endif; ?>
<?php if ($bad): ?><p class="msg bad"><?= h($bad) ?></p><?php endif; ?>

<section class="panel">
  <h2>Change password</h2>
  <?php if (empty($auth['hash'])): ?><p class="msg warn">You are still using the first password. Choose your own.</p><?php else: ?><p class="small muted">Last changed <?= h($auth['changed'] ?? '') ?>.</p><?php endif; ?>
  <form method="post" action="settings.php" class="stack">
    <?= dp_csrf_field() ?><input type="hidden" name="action" value="password">
    <label class="field"><span>Current password</span><input type="password" name="current" autocomplete="current-password" required></label>
    <label class="field"><span>New password <span class="muted small">(8 or more characters)</span></span><input type="password" name="new" autocomplete="new-password" minlength="8" required></label>
    <label class="field"><span>New password again</span><input type="password" name="again" autocomplete="new-password" minlength="8" required></label>
    <button type="submit" class="btn btn-main">Change password</button>
  </form>
</section>

<section class="panel">
  <h2>Your data</h2>
  <p><?= count($drivers) ?> driver<?= count($drivers) === 1 ? '' : 's' ?> saved.
    <?php if ($kind === 'outside'): ?>Kept on the server outside the website folder, so it cannot be opened from the internet and is not on GitHub.
    <?php elseif ($kind === 'inside'): ?>Kept inside the website folder (locked from the internet, not on GitHub).
    <?php else: ?>Kept in a custom folder.<?php endif; ?></p>
  <p>A copy is kept automatically each day a change is made (last 14 days)<?= $backups ? '; latest ' . h(substr(basename($backups[0]), 8, 10)) : '' ?>.</p>
  <p><a class="btn btn-line" href="drivers.php?export=1">Download the driver list (CSV)</a></p>
</section>

<section class="panel">
  <h2>Logged-in devices</h2>
  <p><?= count($sessions) ?> phone<?= count($sessions) === 1 ? '' : 's' ?> or computer<?= count($sessions) === 1 ? '' : 's' ?> logged in. Each stays logged in for <?= DP_SESSION_DAYS ?> days.</p>
  <div class="form-acts">
    <?php if (count($sessions) > 1): ?>
    <form method="post" action="settings.php"><?= dp_csrf_field() ?><input type="hidden" name="action" value="others"><button type="submit" class="btn btn-line">Log out everywhere else</button></form>
    <?php endif; ?>
    <form method="post" action="login.php"><?= dp_csrf_field() ?><input type="hidden" name="action" value="logout"><button type="submit" class="btn btn-line">Log out</button></form>
  </div>
</section>
<?php dp_end();
