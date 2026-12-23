<?php // From checkout.php. Saves order, clears cart, goes to success.php.
require 'includes/app.php'; check_post();
[$items,$total] = cart_items(); if (!$items) go('cart.php');
$name=trim($_POST['name'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $address=trim($_POST['address'] ?? '');
if (!$name || !$address || !preg_match('/^\+?\d{9,14}$/',$phone)) go('checkout.php?error=1');
$pdo->beginTransaction();
$pdo->prepare('INSERT INTO orders (name,phone,address,total) VALUES (?,?,?,?)')->execute([$name,$phone,$address,$total]);
$oid = $pdo->lastInsertId();
$q = $pdo->prepare('INSERT INTO order_items (order_id,product_name,price,qty) VALUES (?,?,?,?)');
foreach ($items as $p) $q->execute([$oid,$p['name'],$p['price'],$p['qty']]);
$pdo->commit();
unset($_SESSION['cart']); $_SESSION['last_order']=$oid; go('success.php');
