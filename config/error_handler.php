
<?php

// Disable displaying errors to website visitors
ini_set("display_errors", "0");
ini_set("display_startup_errors", "0");

// Enable error logging
ini_set("log_errors", "1");

// Report all PHP errors
error_reporting(E_ALL);

// Correct private log directory
$logDirectory = "C:/wamp64/private/logs";

// Create directory if it does not exist
if (!is_dir($logDirectory)) {
    mkdir($logDirectory, 0750, true);
}

// Configure PHP error log
ini_set(
    "error_log",
    $logDirectory . "/php-errors.log"
);

?>
