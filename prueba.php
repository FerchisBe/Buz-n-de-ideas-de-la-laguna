<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

echo "Antes de header<br>";
require __DIR__ . '/includes/header.php';
echo "Después de header<br>";

require __DIR__ . '/includes/footer.php';
echo "Después de footer<br>";