<?php
/*
Plugin Name:        [Beta] BtW Importer - Free Blogger/Blogspot Migration
Plugin URI:         https://github.com/mnasikin/btw-importer
Description:        Simple yet powerful plugin to Migrate Blogger to WordPress in one click for free. Import .atom from Google Takeout and the plugin will migrate your content.
Version:            4.3.4
Author:             M. Nasikin
Author URI:         https://github.com/mnasikin/
License:            GPLv3
License URI:        https://www.gnu.org/licenses/gpl-3.0.html
Domain Path:        /languages
Text Domain:        btw-importer
Requires PHP:       8.1
GitHub Plugin URI:  https://github.com/mnasikin/btw-importer
Primary Branch:     main
*/
if (!defined('ABSPATH'))
    exit;

// updater
$updater = __DIR__ . '/btw-importer-loader.php';
if ( file_exists( $updater ) ) {
    require_once $updater;
}
// end updater

function btw_importer_include_files()
{
    require_once plugin_dir_path(__FILE__) . 'block-converter.php';
    require_once plugin_dir_path(__FILE__) . 'importer.php';
    require_once plugin_dir_path(__FILE__) . 'redirect.php';
    require_once plugin_dir_path(__FILE__) . 'redirect-log.php';
}
add_action('plugins_loaded', 'btw_importer_include_files');
