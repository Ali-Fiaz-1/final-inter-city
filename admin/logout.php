<?php
require_once __DIR__ . '/connection.php';
$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;

