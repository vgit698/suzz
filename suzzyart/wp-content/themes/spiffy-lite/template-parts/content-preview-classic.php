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
<div id="post-<?php the_ID(); ?>" <?php post_class( 'spf-classic-post' ); ?>>
	<h3 class="spf-post"><a href="<?php esc_url( the_permalink() ); ?>"><?php the_title(); ?></a></h3>
	<?php get_template_part( 'template-parts/content-meta', 'header' ); ?>
	<div class="shine-holder">
		<?php echo the_post_thumbnail(); ?>
	</div>
	<div class="spf-content"><?php the_content( esc_html( 'Read more', 'spiffy-lite' ) ); ?></div>
</div>
