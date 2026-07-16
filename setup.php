<?php
require 'config.php';
$c = $con->query("SELECT id FROM users WHERE username='admin'");
if ($c->num_rows == 0) {
    $h = password_hash('admin123', PASSWORD_DEFAULT);
    $con->query("INSERT INTO users(username,password) VALUES('admin','$h')");
    echo "Admin created. Login: admin / admin123. Delete this file now.";
} else echo "Admin already exists. Delete this file.";
