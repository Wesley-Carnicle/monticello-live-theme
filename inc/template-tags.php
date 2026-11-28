<?php
/**
 * Custom template tags for this theme
 *
 * @package Monticello_Live
 */

if ( ! function_exists( 'ml_posted_on' ) ) :
	function ml_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		echo '<span class="posted-on">' . $time_string . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'ml_posted_by' ) ) :
	function ml_posted_by() {
		$byline = sprintf(
			esc_html_x( 'by %s', 'post author', 'monticello-live' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo ' <span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'ml_entry_footer' ) ) :
	function ml_entry_footer() {
		if ( 'post' === get_post_type() ) {
			$categories_list = get_the_category_list( esc_html__( ', ', 'monticello-live' ) );
			if ( $categories_list ) {
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'monticello-live' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'monticello-live' ) );
			if ( $tags_list ) {
				printf( ' <span class="tags-links">' . esc_html__( 'Tagged %1$s', 'monticello-live' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo ' <span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'monticello-live' ),
						array( 'span' => array( 'class' => array() ) )
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					__( 'Edit <span class="screen-reader-text">%s</span>', 'monticello-live' ),
					array( 'span' => array( 'class' => array() ) )
				),
				wp_kses_post( get_the_title() )
			),
			' <span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'ml_fallback_menu' ) ) :
	function ml_fallback_menu() {
		echo '<ul id="primary-menu">';
		echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'monticello-live' ) . '</a></li>';
		echo '<li><a href="' . esc_url( home_url( '/mugshots/' ) ) . '">' . esc_html__( 'Mugshots', 'monticello-live' ) . '</a></li>';
		echo '<li><a href="' . esc_url( home_url( '/obituaries/' ) ) . '">' . esc_html__( 'Obituaries', 'monticello-live' ) . '</a></li>';
		echo '<li><a href="' . esc_url( home_url( '/classifieds/' ) ) . '">' . esc_html__( 'Classifieds', 'monticello-live' ) . '</a></li>';
		echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'monticello-live' ) . '</a></li>';
		echo '</ul>';
	}
endif;
