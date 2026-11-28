<?php
/**
 * The template for displaying the footer
 *
 * @package Monticello_Live
 */
?>

	</div><!-- .site-content -->

	<footer id="colophon" class="site-footer">
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="footer-widgets">
				<?php dynamic_sidebar( 'footer-1' ); ?>
			</div>
		<?php endif; ?>

		<div class="site-info">
			<?php
			printf(
				esc_html__( '© %1$s %2$s. All rights reserved.', 'monticello-live' ),
				esc_html( date_i18n( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
			<span class="sep"> | </span>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Home', 'monticello-live' ); ?>
			</a>
		</div>
	</footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
