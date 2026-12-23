# Run with XAMPP
1. Copy the `shop` folder into `htdocs`.
2. Start Apache and MySQL.
3. phpMyAdmin > Import > `schema.sql`.
4. In the shop folder: `php make_admin.php elvis YourStrongPassword`
5. Open http://localhost/shop/

# Flow
index.php > product.php > cart_add.php > cart.php > checkout.php > place_order.php > success.php

Local learning project. Before going live, change the database user and add HTTPS and login rate limiting.
