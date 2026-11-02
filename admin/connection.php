<?php
require_once __DIR__ . '/../config.php';

// Every admin page except the login form needs an admin login.
if (!in_array(basename($_SERVER['SCRIPT_NAME']), ['index.php', 'logout.php'], true)) {
    require_role('admin', 'index.php');
}
