<?php // Loaded first by every page: session, DB, helpers, layout.
session_start();
require __DIR__.'/../config/db.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function ugx($n){ return 'UGX '.number_format($n); }
function csrf(){ return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
function check_post(){
  if ($_SERVER['REQUEST_METHOD']!=='POST' || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(400); exit('Invalid request. Go back and reload the page.'); }
}
function go($url){ header("Location: $url"); exit; }
function admin_only(){ if (empty($_SESSION['admin'])) go('login.php'); }
function cart_items(){
  global $pdo;
  $cart = $_SESSION['cart'] ?? [];
  if (!$cart) return [[], 0];
  $q = $pdo->prepare('SELECT * FROM products WHERE id IN ('.implode(',', array_fill(0,count($cart),'?')).')');
  $q->execute(array_keys($cart));
  $items = $q->fetchAll(); $total = 0;
  foreach ($items as &$p) { $p['qty']=$cart[$p['id']]; $total += $p['qty']*$p['price']; }
  return [$items, $total];
}
function page_top($title, $base=''){
  $n = array_sum($_SESSION['cart'] ?? []);
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="'.$base.'assets/style.css"></head><body><header><a class="logo" href="'.$base.'index.php">Classico Shop</a><nav><a href="'.$base.'index.php">Products</a><a href="'.$base.'cart.php">Cart ('.$n.')</a><a href="'.$base.'admin/index.php">Admin</a></nav></header><main>';
}
function page_end($base=''){ echo '</main><script src="'.$base.'assets/app.js"></script></body></html>'; }
function card($p){
  echo '<article><a href="product.php?id='.$p['id'].'">'.($p['image'] ? '<img src="'.e($p['image']).'" alt="">' : '<div class="ph">'.e(mb_substr($p['name'],0,1)).'</div>').'<h3>'.e($p['name']).'</h3></a><p class="price">'.ugx($p['price']).'</p><form method="post" action="cart_add.php">'.csrf().'<input type="hidden" name="id" value="'.$p['id'].'"><button>Add to cart</button></form></article>';
}
