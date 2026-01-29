<?php
/**
 * App base URL helper.
 * Works when the project is hosted in a subfolder like /Survey-site.
 */

function app_base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $appRoot = realpath(__DIR__ . '/..'); // .../Survey-site
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;

    if ($appRoot && $docRoot && str_starts_with($appRoot, $docRoot)) {
        $rel = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
        $rel = '/' . ltrim($rel, '/');
        $base = rtrim($rel, '/');
        return $base;
    }

    // Fallback: assume folder name under web root.
    $base = '/' . basename((string)$appRoot);
    return $base;
}

function url_path(string $path): string
{
    $base = app_base_url();
    $path = '/' . ltrim($path, '/');
    return $base . $path;
}
