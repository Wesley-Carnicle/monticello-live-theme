<?php
/**
 * The left sidebar
 *
 * @package Monticello_Live
 */

if ( ! is_active_sidebar( 'sidebar-left' ) ) {
	?>
	<div class="ml-quick-links">
		<?php get_search_form(); ?>
		<a href="https://www.biblegateway.com/" target="_blank" rel="noopener"><?php esc_html_e( 'Bible', 'monticello-live' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/classifieds/' ) ); ?>"><?php esc_html_e( 'Classifieds', 'monticello-live' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/obituaries/' ) ); ?>"><?php esc_html_e( 'Obituaries', 'monticello-live' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/list-of-important-local-websites/' ) ); ?>"><?php esc_html_e( 'Local Websites', 'monticello-live' ); ?></a>
	</div>
	<?php
	return;
}

dynamic_sidebar( 'sidebar-left' );
