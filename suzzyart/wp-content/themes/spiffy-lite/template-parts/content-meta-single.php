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
	<?php if ( ! spiffy_lite_get_theme_mod( 'spiffy_lite_blog_hide_author' ) ) : ?>
		<div class="spf-author spf-meta"><?php esc_html_e( 'By: ', 'spiffy-lite' ); ?><?php the_author(); ?></div>
	<?php endif; ?>
	<?php if ( ! spiffy_lite_get_theme_mod( 'spiffy_lite_blog_hide_date' ) ) : ?>
		<?php the_date( false, '<div class="spf-date spf-meta">', '</div>' ); ?>
	<?php endif; ?>
	<?php if ( ! spiffy_lite_get_theme_mod( 'spiffy_lite_blog_hide_category' ) ) : ?>
		<div class="spf-category spf-meta"><?php the_category( ' &bull; ' ); ?></div>
	<?php endif; ?>
	<?php if ( ! spiffy_lite_get_theme_mod( 'spiffy_lite_blog_hide_comments_count' ) ) : ?>
		<div class="spf-comments-nr spf-meta"><?php comments_number(); ?></div>
	<?php endif; ?>
	<div class="clear"></div>
</div>
