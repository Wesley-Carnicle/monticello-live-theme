<?php
/**
 * The template for displaying search results pages
 *
 * @package Monticello_Live
 */

get_header();
?>

	<aside id="secondary-left" class="sidebar sidebar-left">
		<?php get_sidebar( 'left' ); ?>
	</aside>

	<main id="primary" class="content-area">
		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<h1 class="page-title">
					<?php
					printf(
						esc_html__( 'Search Results for: %s', 'monticello-live' ),
						'<span>' . get_search_query() . '</span>'
					);
					?>
				</h1>
			</header>

			<div class="posts-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'search' );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => __( '&laquo; Previous', 'monticello-live' ),
					'next_text' => __( 'Next &raquo;', 'monticello-live' ),
				)
			);
			?>

		<?php else : ?>

			<?php get_template_part( 'template-parts/content', 'none' ); ?>

		<?php endif; ?>
	</main>

	<aside id="secondary-right" class="sidebar sidebar-right">
		<?php get_sidebar( 'right' ); ?>
	</aside>

<?php
get_footer();
