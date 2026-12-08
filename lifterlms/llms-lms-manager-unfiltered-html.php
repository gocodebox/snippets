<?php // Don't copy this line!
/**
 * Let users with the LMS Manager role save unfiltered HTML, such as iframes, in lessons, courses, and other content.
 *
 * When a user without the `unfiltered_html` capability saves content, WordPress removes the HTML tags it does not allow, including `<iframe>`.
 * WordPress gives this capability to Administrators and Editors, but the LifterLMS LMS Manager role does not have it.
 *
 * Only use this snippet if you trust every LMS Manager as much as an Editor. They will be able to add scripts to any post,
 * and those scripts run for everyone who views it, including Administrators.
 *
 * WordPress still blocks unfiltered HTML for everyone except Super Admins on multisite networks,
 * and for all users when the `DISALLOW_UNFILTERED_HTML` constant is set to true.
 *
 * You can add this recipe to your site by creating a custom plugin
 * or using the Code Snippets plugin available for free in the WordPress repository.
 * Read this companion documentation for step-by-step directions on either method.
 * https://lifterlms.com/docs/adding-custom-code/
 */

/**
 * Grant the `unfiltered_html` capability to users with the LMS Manager role.
 *
 * @param bool[]  $allcaps Capabilities the user has.
 * @param array   $caps    Capabilities being checked.
 * @param array   $args    Arguments of the capability check.
 * @param WP_User $user    User being checked.
 * @return bool[]
 */
function my_llms_lms_manager_unfiltered_html( $allcaps, $caps, $args, $user ) {

	if ( in_array( 'lms_manager', (array) $user->roles, true ) ) {
		$allcaps['unfiltered_html'] = true;
	}

	return $allcaps;
}
add_filter( 'user_has_cap', 'my_llms_lms_manager_unfiltered_html', 10, 4 );
