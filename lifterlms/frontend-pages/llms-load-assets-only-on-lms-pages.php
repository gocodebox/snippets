<?php // Don't copy this line!
/**
 * Stop LifterLMS scripts and stylesheets loading on pages that show no LifterLMS content, such as the home page,
 * regular pages and posts, and blog archives.
 *
 * LifterLMS loads its main stylesheet and scripts on every page so that LifterLMS content placed anywhere always
 * looks and works right. This snippet removes them from the pages that don't need them for visitors who are not
 * logged in. It keeps everything on:
 *
 * - Courses, lessons, quizzes, memberships, certificates, and other LifterLMS and add-on pages (any `llms_` post type).
 * - The course and membership catalogs, and their category and tag archives.
 * - The student dashboard and checkout pages.
 * - Any page or post whose own content contains a LifterLMS shortcode (such as `[lifterlms_courses]`) or block.
 * - Every page for logged-in users, so student notifications keep working.
 *
 * Before using it, make sure no other page shows LifterLMS content from somewhere this snippet can't see. Those
 * pages would lose their LifterLMS styling and features. Check for LifterLMS shortcodes, blocks, or widgets in:
 *
 * - Sidebars, widget areas, headers, footers, and menus.
 * - Theme builder or page builder templates and global layouts, such as Divi Theme Builder, Elementor, Beaver
 *   Builder, or Bricks templates.
 * - Reusable blocks, synced patterns, and template parts.
 * - Pricing tables, login or registration forms, and course lists added by your theme or another plugin.
 *
 * Add the ID of any such page to `$keep_ids` below, for example `array( 12, 34 )`.
 *
 * Test on a staging site first, and clear your site and host caches after adding it.
 *
 * You can add this recipe to your site by creating a custom plugin
 * or using the Code Snippets plugin available for free in the WordPress repository.
 * Read this companion documentation for step-by-step directions on either method.
 * https://lifterlms.com/docs/adding-custom-code/
 */

/**
 * Dequeue LifterLMS assets on pages that show no LifterLMS content.
 *
 * @return void
 */
function my_llms_load_assets_only_on_lms_pages() {

	// Page IDs that show LifterLMS content from a sidebar, template, or layout, for example array( 12, 34 ).
	$keep_ids = array();

	if ( ! function_exists( 'is_lifterlms' ) || is_user_logged_in() ) {
		return;
	}

	if ( is_lifterlms() || is_llms_account_page() || is_llms_checkout() ) {
		return;
	}

	if ( is_singular() ) {

		$post = get_queried_object();

		if ( 0 === strpos( $post->post_type, 'llms_' ) || in_array( $post->ID, $keep_ids, true ) ) {
			return;
		}

		// LifterLMS and add-on shortcodes, and LifterLMS blocks, in the page's own content.
		if ( preg_match( '/\[(lifterlms_|llms_|courses|memberships)|<!-- wp:llms\//', $post->post_content ) ) {
			return;
		}
	}

	foreach ( array( 'lifterlms-styles', 'webui-popover' ) as $handle ) {
		wp_dequeue_style( $handle );
	}

	foreach ( array( 'llms', 'llms-ajax', 'llms-form-checkout', 'webui-popover', 'jquery-ui-tooltip', 'jquery-ui-datepicker', 'jquery-ui-slider' ) as $handle ) {
		wp_dequeue_script( $handle );
	}

	// Inline LifterLMS settings and translations printed in the footer.
	remove_action( 'wp_print_footer_scripts', array( 'LLMS_Frontend_Assets', 'output_footer_scripts' ), 1 );
}
add_action( 'wp_enqueue_scripts', 'my_llms_load_assets_only_on_lms_pages', 100 );
