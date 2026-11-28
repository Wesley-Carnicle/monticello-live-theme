<?php
/**
 * The template for displaying all pages
 *
 * @package Monticello_Live
 */

get_header();
?>

	<aside id="secondary-left" class="sidebar sidebar-left">
		<?php get_sidebar( 'left' ); ?>
	</aside>

	<main id="primary" class="content-area">
		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile;
		?>
	</main>

	<aside id="secondary-right" class="sidebar sidebar-right">
		<?php get_sidebar( 'right' ); ?>
	</aside>

<?php
get_footer();
