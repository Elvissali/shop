<?php // Final page of the flow.
require 'includes/app.php';
if (empty($_SESSION['last_order'])) go('index.php');
page_top('Order placed'); ?>
<h1>Order #<?=(int)$_SESSION['last_order']?> placed</h1><p>We will call you to confirm delivery.</p><a class="btn" href="index.php">Continue shopping</a>
<?php page_end();
