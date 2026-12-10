<?php // Don't copy this line!
/**
 * Stop LifterLMS abilities such as `lifterlms/list-lessons` failing when a meta field has no valid value.
 *
 * WordPress returns `null` for a meta field registered in the REST API when its saved or default value does not
 * match the field's own definition. Elementor's `_elementor_page_settings` does this for every lesson, course, or
 * membership without saved Elementor page settings. LifterLMS abilities reject that `null`, so the whole call fails with:
 * `Ability "lifterlms/list-lessons" has invalid output. Reason: output[0][meta][_elementor_page_settings] is not of type object.`
 *
 * This snippet lets every field inside a LifterLMS ability's output be `null`. It covers all LifterLMS abilities,
 * including list and get abilities for lessons, courses, memberships, and students, and works with meta from any plugin.
 *
 * Requires WordPress 6.9 or later.
 *
 * This is a temporary workaround for https://github.com/gocodebox/lifterlms/issues/3586.
 * It is safe to leave in place, but you can remove it after updating to the LifterLMS release that includes the fix.
 *
 * You can add this recipe to your site by creating a custom plugin
 * or using the Code Snippets plugin available for free in the WordPress repository.
 * Read this companion documentation for step-by-step directions on either method.
 * https://lifterlms.com/docs/adding-custom-code/
 */

/**
 * Allow `null` on every nested property of a JSON Schema.
 *
 * @param array $schema JSON Schema.
 * @return array
 */
function my_llms_abilities_allow_null( $schema ) {

	if ( ! empty( $schema['properties'] ) && is_array( $schema['properties'] ) ) {
		foreach ( $schema['properties'] as $key => $property ) {
			if ( ! is_array( $property ) ) {
				continue;
			}
			$property = my_llms_abilities_allow_null( $property );
			if ( isset( $property['type'] ) ) {
				$property['type'] = array_values( array_unique( array_merge( (array) $property['type'], array( 'null' ) ) ) );
			}
			$schema['properties'][ $key ] = $property;
		}
	}

	foreach ( array( 'items', 'additionalProperties' ) as $keyword ) {
		if ( ! empty( $schema[ $keyword ] ) && is_array( $schema[ $keyword ] ) ) {
			$schema[ $keyword ] = my_llms_abilities_allow_null( $schema[ $keyword ] );
		}
	}

	return $schema;
}

/**
 * Relax the output schema of LifterLMS abilities when they are registered.
 *
 * @param array  $args Ability arguments.
 * @param string $name Ability name, with its namespace.
 * @return array
 */
function my_llms_abilities_null_meta_fix( $args, $name ) {

	if ( 0 === strpos( $name, 'lifterlms/' ) && ! empty( $args['output_schema'] ) && is_array( $args['output_schema'] ) ) {
		$args['output_schema'] = my_llms_abilities_allow_null( $args['output_schema'] );
	}

	return $args;
}
add_filter( 'wp_register_ability_args', 'my_llms_abilities_null_meta_fix', 10, 2 );
