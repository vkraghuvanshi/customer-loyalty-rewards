<?php
// Run once from a local environment, then DELETE this file before deployment.
require __DIR__ . '/includes/bootstrap.php';
$email = 'admin@example.com';
$password = 'ChangeThisAdmin123!';
$name = 'Factory Administrator';
$stmt=$pdo->prepare('SELECT id FROM users WHERE email=?');$stmt->execute([$email]);
if($stmt->fetch()) { echo 'Admin already exists. Delete setup_admin.php now.'; exit; }
$stmt=$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
$stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
$pdo->exec("INSERT INTO rewards(title,description,points_cost) VALUES ('Discount Coupon','A sample discount coupon for your next purchase.',100),('Free Product','Redeem points for one eligible product.',500),('Premium Gift Box','A sample premium gift box reward.',1000)");
echo 'Admin created: admin@example.com / ChangeThisAdmin123! Sample rewards added. DELETE setup_admin.php immediately.';
