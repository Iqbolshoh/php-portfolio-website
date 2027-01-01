<?php
require __DIR__ . '/../includes/app.php';

csrf_require();
$_SESSION = [];
session_regenerate_id(true);
session_destroy();
header('Location: login.php');
exit;
