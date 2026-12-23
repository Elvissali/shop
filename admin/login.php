<?php // Admin sign-in, then index.php.
require '../includes/app.php'; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_post();
  $q=$pdo->prepare('SELECT * FROM admins WHERE username=?');
  $q->execute([$_POST['username'] ?? '']); $a=$q->fetch();
  if ($a && password_verify($_POST['password'], $a['password'])) { session_regenerate_id(true); $_SESSION['admin']=$a['id']; go('index.php'); }
  $err='Wrong username or password.';
}
page_top('Admin login','../'); 
?>
<div class="box">
  <h1>Admin login</h1>
  <p class="error"><?=$err?></p>
  <form class="stack" method="post" action="login.php"><?=csrf()?>
      <input name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit">
      <button>Log in</button>
  </form>
</div>
<?php page_end('../');
