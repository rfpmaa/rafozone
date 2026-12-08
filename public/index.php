<?php

use CodeIgniter\Boot;
use Config\Paths;

/*
 *---------------------------------------------------------------
 * CHECK PHP VERSION
 *---------------------------------------------------------------
 */

$minPhpVersion = '8.2'; // If you update this, don't forget to update `spark`.
if (version_compare(PHP_VERSION, $minPhpVersion, '<')) {
    $message = sprintf(
        'Your PHP version must be %s or higher to run CodeIgniter. Current version: %s',
        $minPhpVersion,
        PHP_VERSION,
    );

    header('HTTP/1.1 503 Service Unavailable.', true, 503);
    echo $message;

    exit(1);
}

/*
 *---------------------------------------------------------------
 * SET THE CURRENT DIRECTORY
 *---------------------------------------------------------------
 */

// Path to the front controller (this file)
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Ensure the current directory is pointing to the front controller's directory
if (getcwd() . DIRECTORY_SEPARATOR !== FCPATH) {
    chdir(FCPATH);
}

/*
 *---------------------------------------------------------------
 * BOOTSTRAP THE APPLICATION
 *---------------------------------------------------------------
 * This process sets up the path constants, loads and registers
 * our autoloader, along with Composer's, loads our constants
 * and fires up an environment-specific bootstrapping.
 */

// LOAD OUR PATHS CONFIG FILE
// This is the line that might need to be changed, depending on your folder structure.
require FCPATH . '../app/Config/Paths.php';
// ^^^ Change this line if you move your application folder

$paths = new Paths();

$writablePath = getenv('CI_WRITABLE_PATH');
if ($writablePath !== false && $writablePath !== '') {
    $paths->writableDirectory = rtrim($writablePath, '\\/') . DIRECTORY_SEPARATOR;

    if (! is_dir($paths->writableDirectory) && ! mkdir($paths->writableDirectory, 0775, true) && ! is_dir($paths->writableDirectory)) {
        throw new RuntimeException('Unable to create the configured writable directory.');
    }

    foreach (['cache', 'debugbar', 'logs', 'session', 'uploads'] as $directoryName) {
        $directory = rtrim($paths->writableDirectory, '\\/') . DIRECTORY_SEPARATOR . $directoryName;

        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException(sprintf('Unable to create writable directory "%s".', $directory));
        }

        if (! is_writable($directory)) {
            throw new RuntimeException(sprintf('Writable directory "%s" is not writable.', $directory));
        }
    }
}

// LOAD THE FRAMEWORK BOOTSTRAP FILE
require $paths->systemDirectory . '/Boot.php';

exit(Boot::bootWeb($paths));
