<?php // Run once in terminal: php make_admin.php USERNAME PASSWORD
if (PHP_SAPI!=='cli' || $argc<3) exit("Usage (terminal only): php make_admin.php USERNAME PASSWORD\n");
require 'config/db.php';
$pdo->prepare('INSERT INTO admins (username,password) VALUES (?,?)')->execute([$argv[1], password_hash($argv[2], PASSWORD_DEFAULT)]);
echo "Admin created\n";
