<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$coreRuntime = realpath(__DIR__ . '/../node_modules/squint-cljs/src/squint/core.js');
$styleSheet = realpath(__DIR__ . '/style.css');
if ($coreRuntime === false || $styleSheet === false) {
    throw new RuntimeException('Example assets not found. Run the dependency setup first.');
}

putenv('PHEL_SQUINT_CORE_PATH=' . $coreRuntime);
putenv('PHEL_STYLE_PATH=' . $styleSheet);

\Phel::run(__DIR__ . '/..', 'example.entry');
