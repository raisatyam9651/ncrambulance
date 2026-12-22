<?php
require __DIR__ . '/_lib.php';

if (dp_dir() === '') dp_fail('Setup problem: the website cannot create a folder to keep driver details in. Ask your hosting support to allow PHP to write files.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    if (dp_session()) { dp_check_csrf(); dp_end_sessions(); }
    header('Location: login.php?out=1');
    exit;
}
if (dp_session()) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $wait = dp_login_wait();
    if ($wait > 0) {
        $error = 'Too many wrong tries. Wait ' . ceil($wait / 60) . ' minute(s) and try again.';
    } elseif (password_verify((string) ($_POST['password'] ?? ''), dp_password_hash())) {
        dp_login_attempt(true);
        dp_start_session();
        header('Location: index.php');
        exit;
    } else {
        dp_login_attempt(false);
        usleep(400000);
        $error = 'That password is not right.';
    }
}

dp_start('Log in');
?>
<section class="login">
  <h1>Log in</h1>
  <p class="muted">For the <?= h(BRAND) ?> dispatch desk only.</p>
  <?php if (isset($_GET['out'])): ?><p class="msg ok">You are logged out.</p><?php endif; ?>
  <?php if ($error): ?><p class="msg bad"><?= h($error) ?></p><?php endif; ?>
  <form method="post" action="login.php" class="stack">
    <label class="field"><span>Password</span>
      <input type="password" name="password" autocomplete="current-password" required autofocus>
    </label>
    <button class="btn btn-main" type="submit">Log in</button>
  </form>
</section>
<?php dp_end();
