/**
 * File customizer.js.
 * Theme Customizer enhancements for a better user experience.
 */
( function ( $ ) {
	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function ( value ) {
		value.bind( function ( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	wp.customize( 'ml_primary_color', function ( value ) {
		value.bind( function ( to ) {
			document.documentElement.style.setProperty( '--ml-primary', to );
		} );
	} );
}( jQuery ) );
