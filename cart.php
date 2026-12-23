<?php // Shows the session cart. Posts to itself to update, links to checkout.php.
require 'includes/app.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_post();
  foreach ($_POST['qty'] ?? [] as $id=>$n) {
    if ((int)$n < 1) unset($_SESSION['cart'][(int)$id]);
    elseif (isset($_SESSION['cart'][(int)$id])) $_SESSION['cart'][(int)$id] = min(99,(int)$n);
  }
  go('cart.php');
}
[$items,$total] = cart_items(); page_top('Cart'); ?>
<h1>Your cart</h1>
<?php if (!$items): ?><p>Your cart is empty. <a href="index.php">Browse products</a></p>
<?php else: ?><form method="post"><?=csrf()?><table>
<?php foreach ($items as $p): ?><tr><td><?=e($p['name'])?></td><td><input type="number" name="qty[<?=$p['id']?>]" value="<?=$p['qty']?>" min="0" max="99"></td><td><?=ugx($p['qty']*$p['price'])?></td></tr><?php endforeach; ?>
</table><p class="price">Total: <?=ugx($total)?></p><button>Update cart</button> <a class="btn" href="checkout.php">Checkout</a></form>
<p>Set quantity to 0 and update to remove an item.</p>
<?php endif; page_end();
