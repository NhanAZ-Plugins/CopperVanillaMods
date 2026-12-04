<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root . DIRECTORY_SEPARATOR . 'src', FilesystemIterator::SKIP_DOTS),
);

$failed = false;
foreach ($iterator as $file) {
    if (!$file instanceof SplFileInfo || $file->getExtension() !== 'php') {
        continue;
    }

    passthru(PHP_BINARY . ' -l ' . escapeshellarg($file->getPathname()), $exitCode);
    $failed = $failed || $exitCode !== 0;
}

exit($failed ? 1 : 0);
