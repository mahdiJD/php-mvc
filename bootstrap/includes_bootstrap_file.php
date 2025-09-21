<?php
$files = [
    '../bootstrap/logging.php',
    '../bootstrap/exceptionHandler.php',
];
foreach ($files as $file) {
    require_once $file;
}