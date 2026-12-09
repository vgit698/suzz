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
	<?php if ( ! spiffy_lite_get_theme_mod( 'spiffy_lite_blog_hide_comments_count' ) ) : ?>
		<div class="spf-comments-nr spf-meta"><?php comments_number(); ?></div>
	<?php endif; ?>
	<div class="clear"></div>
</div>
