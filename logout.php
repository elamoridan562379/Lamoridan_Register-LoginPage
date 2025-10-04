<?php
require_once 'Auth.php';
require_once 'Database.php';

$db = new Database();
$auth = new Auth($db);

$auth->logout();
header("Location: login.php");
exit;
