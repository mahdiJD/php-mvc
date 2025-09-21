<?php
function log_error($message)
{
    $logFile = fopen(__DIR__ . "/log.txt", "a+") or cant_logging('log error cant write log file'.PHP_EOL);
    fwrite($logFile, $message . PHP_EOL);
    fclose($logFile);
}

function cant_logging($message)
{
    error_log($message);
    die('server is not connected');
}

?>