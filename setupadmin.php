<?php // Put in the shop folder. Open http://localhost/shop/setupadmin.php, then DELETE this file.
require __DIR__.'/includes/app.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
  http_response_code(403);
  exit('Open this page on the server computer using localhost.');
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_post();
  $user = trim($_POST['username'] ?? '');
  $pass = $_POST['password'] ?? '';

  if ($user === '' || strlen($pass) < 8) {
    $msg = 'Enter a username and a password of at least 8 characters.';
  } else {
    // Creates the admin, or resets the password if the username exists
    $pdo->prepare('INSERT INTO admins (username, password) VALUES (?, ?)
                   ON DUPLICATE KEY UPDATE password = VALUES(password)')
        ->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);
    $msg = 'Admin saved. Delete setupadmin.php now, then log in.';
  }
}

page_top('Set up admin'); ?>
<div class="box">
  <h1>Set up admin</h1>
  <p><?= e($msg) ?></p>
  <form class="stack" method="post"><?= csrf() ?>
    <input name="username" placeholder="Username" maxlength="50" required>
    <input type="password" name="password" placeholder="Password (8+ characters)" minlength="8" required>
    <button>Save admin</button>
  </form>
  <p><a href="admin/login.php">Go to admin login</a></p>
</div>
<?php page_end();
