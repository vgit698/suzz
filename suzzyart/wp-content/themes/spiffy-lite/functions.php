<?php
/**
 * Spiffy functions and definitions
 *
 * @package spiffy-lite
 * @subpackage spiffy-lite
 * @since Spiffy Lite 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

require_once( get_template_directory() . '/functions/theme-setup.php' );
require_once( get_template_directory() . '/functions/enqueue-scripts.php' );
require_once( get_template_directory() . '/functions/theme-options.php' );
require_once( get_template_directory() . '/functions/theme-widgets.php' );
