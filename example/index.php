<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$coreRuntime = realpath(__DIR__ . '/../node_modules/squint-cljs/src/squint/core.js');
if ($coreRuntime === false) {
    throw new RuntimeException('Squint runtime not found. Run npm install.');
}

putenv('PHEL_SQUINT_CORE_PATH=' . $coreRuntime);

\Phel::run(__DIR__ . '/..', 'example.entry');
