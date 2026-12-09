<?php
/**
 * Posts display grid
 *
 * @package spiffy-lite
 * @subpackage tempolate-parts
 * @since Spiffy Lite 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( have_posts() ) :
	while ( have_posts() ) :

		the_post();
		get_template_part( 'template-parts/content-single' );
	endwhile;
endif;
