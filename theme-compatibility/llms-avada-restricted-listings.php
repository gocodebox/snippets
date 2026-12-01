<?php // Don't copy this line!
/**
 * Let Avada render its layout sections (header, page title bar, footer, and post cards) on archives and related posts lists that include membership-restricted posts.
 *
 * Without this, visitors without access see the restriction notice in place of those sections.
 * Restricted posts still show the restriction notice in their post cards.
 *
 * Requires a LifterLMS version that includes `LLMS_Template_Loader::maybe_restrict_listed_post_pages()`; it does nothing on older versions.
 *
 * You can add this recipe to your site by creating a custom plugin
 * or using the Code Snippets plugin available for free in the WordPress repository.
 * Read this companion documentation for step-by-step directions on either method.
 * https://lifterlms.com/docs/adding-custom-code/
 */

/**
 * Retrieve LifterLMS's listed content callback on `the_content`.
 *
 * @return array|null
 */
function my_llms_avada_listed_content_callback() {

	static $callback = null;

	if ( null === $callback && method_exists( 'LLMS_Template_Loader', 'maybe_restrict_listed_post_pages' ) && isset( $GLOBALS['wp_filter']['the_content']->callbacks[9999] ) ) {
		foreach ( $GLOBALS['wp_filter']['the_content']->callbacks[9999] as $item ) {
			if ( is_array( $item['function'] ) && $item['function'][0] instanceof LLMS_Template_Loader && 'maybe_restrict_listed_content' === $item['function'][1] ) {
				$callback = $item['function'];
			}
		}
	}

	return $callback;
}

/**
 * Number of Avada layout sections being rendered.
 *
 * @return int
 */
function my_llms_avada_sections_depth( $change = 0 ) {

	static $depth = 0;

	$depth = max( 0, $depth + $change );

	return $depth;
}

/**
 * Remove the listed content callback while Avada renders a layout section.
 */
function my_llms_avada_remove_listed_content_callback() {

	$callback = my_llms_avada_listed_content_callback();
	if ( 1 === my_llms_avada_sections_depth( 1 ) && $callback ) {
		remove_filter( 'the_content', $callback, 9999 );
	}
}
add_action( 'awb_remove_third_party_the_content_changes', 'my_llms_avada_remove_listed_content_callback' );

/**
 * Add the listed content callback back once Avada has rendered its outermost layout section.
 */
function my_llms_avada_readd_listed_content_callback() {

	if ( 0 === my_llms_avada_sections_depth() ) {
		return;
	}

	$callback = my_llms_avada_listed_content_callback();
	if ( 0 === my_llms_avada_sections_depth( -1 ) && $callback ) {
		add_filter( 'the_content', $callback, 9999 );
	}
}
add_action( 'awb_readd_third_party_the_content_changes', 'my_llms_avada_readd_listed_content_callback' );
