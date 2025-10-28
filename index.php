<?php
/*
 |---------------------------------------------------------------
 | APPLICATION ENVIRONMENT
 |---------------------------------------------------------------
 */
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

/*
 |---------------------------------------------------------------
 | ERROR REPORTING
 |---------------------------------------------------------------
 */
switch (ENVIRONMENT) {
    case 'development':
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    break;
    default:
        error_reporting(0);
        ini_set('display_errors', 0);
    break;
}

/*
 |---------------------------------------------------------------
 | SYSTEM FOLDER NAME
 |---------------------------------------------------------------
 */
$system_path = 'system';
$application_folder = 'application';
$view_folder = '';

/*
 |---------------------------------------------------------------
 | Resolve the system path
 |---------------------------------------------------------------
 */
if (realpath($system_path) !== FALSE) {
    $system_path = realpath($system_path).'/';
}

$system_path = rtrim($system_path, '/').'/';

// Make sure the system path is correct
if ( ! is_dir($system_path)) {
    exit("Your system folder path does not appear to be set correctly.");
}

/*
 |---------------------------------------------------------------
 | MAIN PATH CONSTANTS
 |---------------------------------------------------------------
 */
define('BASEPATH', str_replace("\\", "/", $system_path));
define('FCPATH', str_replace("\\", "/", dirname(__FILE__).'/'));
define('SYSDIR', trim(strrchr(trim(BASEPATH, '/'), '/'), '/'));

// The path to the "application" folder
if (is_dir($application_folder)) {
    define('APPPATH', $application_folder.'/');
} else {
    if ( ! is_dir(BASEPATH.$application_folder.'/')) {
        exit("Your application folder path does not appear to be set correctly.");
    }
    define('APPPATH', BASEPATH.$application_folder.'/');
}

// The path to the "views" folder
if (is_dir($view_folder)) {
    define('VIEWPATH', $view_folder.'/');
} else {
    if ( ! is_dir(APPPATH.$view_folder.'/')) {
        $view_folder = APPPATH.'views';
    } else {
        $view_folder = APPPATH.$view_folder;
    }
    define('VIEWPATH', $view_folder.'/');
}

/*
 |---------------------------------------------------------------
 | ✅ PHP 8.2 Compatibility Patch for Dynamic Properties
 |---------------------------------------------------------------
 */
if (version_compare(PHP_VERSION, '8.2.0', '>=')) {
    $patchFiles = [
        BASEPATH.'core/Controller.php',
        BASEPATH.'core/Model.php',
        BASEPATH.'core/Loader.php',
        BASEPATH.'database/DB_driver.php',
        BASEPATH.'database/drivers/mysqli/mysqli_driver.php',
        BASEPATH.'core/Input.php',
        BASEPATH.'core/Router.php',
        BASEPATH.'core/URI.php',
    ];

    foreach ($patchFiles as $path) {
        if (file_exists($path)) {
            $code = file_get_contents($path);
            if (!str_contains($code, '#[\\AllowDynamicProperties]')) {
                $patched = preg_replace('/(class\s+CI_)/', "#[\\AllowDynamicProperties]\n\\1", $code, 1);
                file_put_contents($path, $patched);
            }
        }
    }
}

/*
 |---------------------------------------------------------------
 | BOOTSTRAP THE FRAMEWORK
 |---------------------------------------------------------------
 */
require_once BASEPATH.'core/CodeIgniter.php';
