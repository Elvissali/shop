<?php // Add, edit, delete products and view orders. Posts to itself.
require '../includes/app.php'; admin_only();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_post(); $id=(int)($_POST['id'] ?? 0);
  if (isset($_POST['logout'])) { unset($_SESSION['admin']); go('login.php'); }
  if (isset($_POST['delete'])) $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
  else {
    $d=[trim($_POST['name']), max(0,(int)$_POST['price']), trim($_POST['description']), trim($_POST['image'])];
    if ($id) { $d[]=$id; $pdo->prepare('UPDATE products SET name=?,price=?,description=?,image=? WHERE id=?')->execute($d); }
    else $pdo->prepare('INSERT INTO products (name,price,description,image) VALUES (?,?,?,?)')->execute($d);
  }
  go('index.php');
}
$q=$pdo->prepare('SELECT * FROM products WHERE id=?');
$q->execute([(int)($_GET['edit'] ?? 0)]);
$p=$q->fetch() ?: ['id'=>0,'name'=>'','price'=>'','description'=>'','image'=>''];
page_top('Admin','../'); ?>

<h1><?=$p['id']?'Edit product':'Add product'?></h1>
<form class="stack box" method="post" action="index.php">
  <?=csrf()?>
<input type="hidden" name="id" value="<?=$p['id']?>">
<input name="name" placeholder="Name" value="<?=e($p['name'])?>" required>
<input type="number" name="price" placeholder="Price in UGX" min="0" value="<?=e($p['price'])?>" required>
<textarea name="description" placeholder="Description">
  <?=e($p['description'])?>
</textarea>
<input name="image" placeholder="Image URL (optional)" value="<?=e($p['image'])?>">
<button>Save product</button>
</form>
<h2>Products</h2>
<table>
  <?php foreach ($pdo->query('SELECT * FROM products ORDER BY id DESC') as $r): ?>
<tr>
  <td><?=e($r['name'])?></td>
  <td><?=ugx($r['price'])?></td>
  <td><a href="?edit=<?=$r['id']?>">Edit</a></td>
  <td>
    <form method="post" data-confirm="Delete this product?">
    <?=csrf()?>
    <input type="hidden" name="id" value="<?=$r['id']?>">
    <button name="delete">Delete</button>
  </form>
</td>
</tr>
<?php endforeach; ?>
</table>
<h2>Orders</h2>
<table>
  <?php foreach ($pdo->query('SELECT * FROM orders ORDER BY id ASC') as $o): ?>
<tr>
  <td>#<?=$o['id']?></td>
  <td><?=e($o['name'])?><br>
  <?=e($o['phone'])?><br>
  <?=e($o['address'])?></td>
  <td><?=ugx($o['total'])?></td>
</tr>
<?php endforeach; ?>
</table>
<form method="post"><?=csrf()?>
<button name="logout">Log out</button>
</form>
<?php page_end('../');
