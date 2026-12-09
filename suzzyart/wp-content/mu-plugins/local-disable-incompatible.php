<?php
/**
 * Plugin Name: Local: disable PHP 8-incompatible plugins
 * Description: Local XAMPP copy only. NextGEN Gallery 3.3.5 (2020) has a fatal syntax error on PHP 8+.
 *              It is not used in any published content. Delete this file to load it again.
 */
add_filter( 'option_active_plugins', function ( $plugins ) {
	return array_values( array_diff( (array) $plugins, array( 'nextgen-gallery/nggallery.php' ) ) );
} );
