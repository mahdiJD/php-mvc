<?php
set_exception_handler(function(Throwable $e) {
    log_error( 'Exception :' . $e->getMessage() );
    log_error(' error: ' . $e->getMessage() . ' in ' . $e->getFile(). ' on line ' . $e->getLine() . PHP_EOL);


    header('Content-Type: application/json');
    header("Status: 500");
    echo json_encode([
        'response' => [
            'code' => '500 Internal Server Error.exception',
            'message' => 'call to admin',
        ],
    ]);
});

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
});

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [ E_ERROR , E_PARSE , E_CORE_ERROR , E_CORE_WARNING , E_COMPILE_ERROR ])) {
        log_error( 'Shutdown error: ' . $error['message'] . ' in ' . $error['file'] . ' on line ' . $error['line'] . PHP_EOL);

        header('Content-Type: application/json');
        header("Status: 500");
        echo json_encode([
            'response' => [
                'code' => '500 Internal Server Error. shutdown',
                'message' => 'call to admin',
            ],
        ]);
    }
});