<?php
/**
 * Plugin Name:       TALD Legal Directory
 * Plugin URI:        https://truckaccidentlawyersdir.com/
 * Description:       Structured truck-accident attorney directory, typo-tolerant corridor search, 72-hour evidence guide, native FAQ, and context-carrying 3-field case review intake for Truck Accident Lawyers Directory (TALD).
 * Version:           1.1.10
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Author:            Nebojsa Despotovic (VLAH)
 * Text Domain:       tald-directory
 *
 * @package Tald\Directory
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('TALD_DIR_VERSION', '1.1.10');
define('TALD_DIR_FILE', __FILE__);
define('TALD_DIR_PATH', plugin_dir_path(__FILE__));
define('TALD_DIR_URL', plugin_dir_url(__FILE__));

// Lightweight PSR-4 autoloader for Tald\Directory\*
spl_autoload_register(static function (string $class): void {
    $prefix = 'Tald\\Directory\\';
    $len    = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative = substr($class, $len);
    $file     = TALD_DIR_PATH . 'src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_readable($file)) {
        require_once $file;
    }
});

register_activation_hook(__FILE__, [\Tald\Directory\Core\Activator::class, 'activate']);
register_deactivation_hook(__FILE__, [\Tald\Directory\Core\Activator::class, 'deactivate']);

add_action('plugins_loaded', static function (): void {
    \Tald\Directory\Core\Plugin::instance()->init();
});
