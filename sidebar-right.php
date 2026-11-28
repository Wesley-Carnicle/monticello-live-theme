<?php
/**
 * The right sidebar
 *
 * @package Monticello_Live
 */

if ( ! is_active_sidebar( 'sidebar-right' ) ) {
	return;
}

dynamic_sidebar( 'sidebar-right' );
