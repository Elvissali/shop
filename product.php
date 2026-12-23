<?php // Called by product cards: product.php?id=N. Posts to cart_add.php.
require 'includes/app.php';
$q = $pdo->prepare('SELECT * FROM products WHERE id=?'); $q->execute([(int)($_GET['id'] ?? 0)]);
$p = $q->fetch(); if (!$p) go('index.php');
page_top($p['name']); ?>
<div class="box">
<?php if ($p['image']) echo '<img src="'.e($p['image']).'" alt="">'; ?>
<h1><?=e($p['name'])?></h1><p class="price"><?=ugx($p['price'])?></p><p><?=e($p['description'])?></p>
<form method="post" action="cart_add.php"><?=csrf()?><input type="hidden" name="id" value="<?=$p['id']?>">
<label>Quantity <input type="number" name="qty" value="1" min="1" max="99"></label><button>Add to cart</button></form>
</div>
<?php page_end();
