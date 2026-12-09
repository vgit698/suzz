<?php
/**
 * Default body template
 *
 * @package spiffy-lite
 * @subpackage tempolate-parts
 * @since Spiffy Lite 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="spf-post-meta">
	<?php if ( ! spiffy_lite_get_theme_mod( 'spiffy_lite_blog_hide_date' ) ) : ?>
		<div class="spf-date spf-meta"><?php echo get_the_date( false, $post->ID ); ?></div>
	<?php endif; ?>
	<div class="clear"></div>
</div>
