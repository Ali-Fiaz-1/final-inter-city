<?php
require_once __DIR__ . '/../config.php';

// Every driver page except the login form needs a driver login.
if (!in_array(basename($_SERVER['SCRIPT_NAME']), ['index.php', 'logout.php'], true)) {
    require_role('driver', 'index.php');
}
