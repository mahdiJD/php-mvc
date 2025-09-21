<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../bootstrap/includes_bootstrap_file.php';
new Core\App();

//$routingObj = new Routing();








//dd($routingObj);
function dd($input) : void
{
    echo "<pre>";
    var_dump($input);
    echo "</pre>";
    die;
}
function ddd($input) : void
{
    json_encode(var_dump($input));
    die;
}
