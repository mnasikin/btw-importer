<?php
require_once __DIR__ . '/updater/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

$btw_importer_updater_folder = basename(dirname(__FILE__));

$myUpdateChecker = PucFactory::buildUpdateChecker(
    'https://github.com/mnasikin/btw-importer/',
    __DIR__ . '/btw-importer.php',
    $btw_importer_updater_folder
);
$myUpdateChecker->setBranch('main');
$myUpdateChecker->getVcsApi()->enableReleaseAssets();
$myUpdateChecker->setAuthentication('');
