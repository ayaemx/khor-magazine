<?php
/**
 * Plugin Name:       Khor Toolkit
 * Plugin URI:        https://github.com/ayaemx/khor-magazine
 * Description:       Editorial tools for a bilingual magazine: language and translation links per story, reading time, story blocks, a filterable story finder with a REST endpoint, and search metadata.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Aya Emad
 * Author URI:        https://github.com/ayaemx
 * License:           GPL-2.0-or-later
 * Text Domain:       khor-toolkit
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

define( 'KHOR_TOOLKIT_VERSION', '1.0.0' );
define( 'KHOR_TOOLKIT_DIR', plugin_dir_path( __FILE__ ) );
define( 'KHOR_TOOLKIT_URL', plugin_dir_url( __FILE__ ) );

require KHOR_TOOLKIT_DIR . 'includes/language.php';
require KHOR_TOOLKIT_DIR . 'includes/reading-time.php';
require KHOR_TOOLKIT_DIR . 'includes/stories.php';
require KHOR_TOOLKIT_DIR . 'includes/rest.php';
require KHOR_TOOLKIT_DIR . 'includes/metadata.php';
require KHOR_TOOLKIT_DIR . 'includes/look-switch.php';
require KHOR_TOOLKIT_DIR . 'includes/blocks.php';
