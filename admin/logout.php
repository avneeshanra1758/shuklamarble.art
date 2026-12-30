<?php
require_once __DIR__ . '/../includes/init.php';
$_SESSION = [];
session_destroy();
header('Location: ' . ADMIN_URL . '/index.php');
exit;
