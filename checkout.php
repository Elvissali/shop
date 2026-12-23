<?php // From cart.php. Form posts to place_order.php.
require 'includes/app.php';
[$items,$total] = cart_items(); if (!$items) go('cart.php');
page_top('Checkout'); ?>
<div class="box"><h1>Checkout</h1><p class="price">Total: <?=ugx($total)?></p>
<?php if (isset($_GET['error'])) echo '<p class="error">Enter your name, a valid phone number and address.</p>'; ?>
<form class="stack" method="post" action="place_order.php"><?=csrf()?>
<input name="name" placeholder="Full name" maxlength="100" required>
<input name="phone" placeholder="Phone, e.g. 0700000000" maxlength="15" required>
<textarea name="address" placeholder="Delivery address" maxlength="255" required></textarea>
<p>Payment: cash on delivery</p><button>Place order</button></form></div>
<?php page_end();
