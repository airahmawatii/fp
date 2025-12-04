<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Models
foreach (glob(__DIR__ . "/models/*.php") as $file) {
    require_once $file;
}

// Services
foreach (glob(__DIR__ . "/services/*.php") as $file) {
    require_once $file;
}
