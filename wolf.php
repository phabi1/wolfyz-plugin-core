<?php

/*
Plugin Name: Wolf Core
Plugin URI: http://wordpress.org/plugins/wolf-core/
Description: This is not just a plugin, it symbolizes the hope and enthusiasm of an entire generation summed up in two words sung most famously by Louis Armstrong: Hello, Dolly. When activated you will randomly see a lyric from <cite>Hello, Dolly</cite> in the upper right of your admin screen on every page.
Author: Phabi1
Version: 0.0.1
Author URI: http://www.rollerlesloups.fr/
*/

require __DIR__ . '/vendor/autoload.php';

define('WOLF_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WOLF_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WOLF_CACHE_DIR', WOLF_PLUGIN_DIR . 'cache/');

$plugin = new \Wolf\Core\Plugin();
$plugin->run();