<?php
/**
 * Clean uninstall: removes plugin settings only.
 * Preserves tald_attorney listings and tald_lead submissions so data is never lost accidentally.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('tald_directory_settings');
