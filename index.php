<?php // Start page. Search form reloads this file (GET). Cards go to product.php or cart_add.php.
require 'includes/app.php';
$s = trim($_GET['q'] ?? '');
$q = $pdo->prepare('SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC');
$q->execute(["%$s%"]); $rows = $q->fetchAll();
page_top('Products'); ?>
<h1>Shop our products</h1>
<form class="search"><input name="q" value="<?=e($s)?>" placeholder="Search products"><button>Search</button></form>
<div class="grid"><?php foreach ($rows as $p) card($p); ?></div>
<?php if (!$rows) echo '<p>No products found. Try another word.</p>'; page_end();
