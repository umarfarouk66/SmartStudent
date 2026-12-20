<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Normalize subdirectory SCRIPT_NAME/PHP_SELF for XAMPP Apache subdirectory and case-insensitive Windows paths.
if (PHP_SAPI !== 'cli' && isset($_SERVER['REQUEST_URI'], $_SERVER['SCRIPT_NAME'])) {
    $rawUri = $_SERVER['REQUEST_URI'];
    $rawPath = strtok($rawUri, '?') ?: '/';
    $decodedPath = rawurldecode($rawPath);
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $publicDir = rtrim($scriptDir, '/');
    $projectDir = rtrim(dirname($publicDir), '/');

    $matchSubdir = static function (string $path, string $candidate): ?string {
        if ($candidate === '' || $candidate === '/') {
            return null;
        }
        $len = strlen($candidate);
        if (strncasecmp($path, $candidate, $len) === 0 && (! isset($path[$len]) || $path[$len] === '/')) {
            return substr($path, 0, $len);
        }

        return null;
    };

    $matchedPrefix = $matchSubdir($decodedPath, $publicDir)
        ?? $matchSubdir($decodedPath, $projectDir);

    if ($matchedPrefix !== null) {
        $_SERVER['SCRIPT_NAME'] = $matchedPrefix.'/index.php';
        $_SERVER['PHP_SELF'] = $matchedPrefix.'/index.php';
    }
}

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
