<?php
require 'config.php';
$rows = pdo()->query("SELECT * FROM admins")->fetchAll();
var_dump($rows);
