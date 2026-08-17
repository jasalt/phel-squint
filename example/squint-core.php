<?php

declare(strict_types=1);

$runtime = __DIR__ . '/../node_modules/squint-cljs/src/squint/core.js';

if (!is_file($runtime)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Squint runtime not found. Run npm install.';
    exit;
}

header('Content-Type: application/javascript; charset=utf-8');
readfile($runtime);
