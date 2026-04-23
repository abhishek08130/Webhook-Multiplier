<?php
$config = require __DIR__ . '/config/config.php';
require __DIR__ . '/src/Auth.php';

$auth = new Auth($config);
$auth->logout();

header("Location: index.php");
exit;
