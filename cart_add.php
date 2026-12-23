<?php // Receives POST from index.php / product.php, then redirects to cart.php.
require 'includes/app.php'; check_post();
$id = (int)$_POST['id']; $qty = max(1, min(99, (int)($_POST['qty'] ?? 1)));
$q = $pdo->prepare('SELECT id FROM products WHERE id=?'); $q->execute([$id]);
if ($q->fetch()) $_SESSION['cart'][$id] = min(99, ($_SESSION['cart'][$id] ?? 0) + $qty);
go('cart.php');
