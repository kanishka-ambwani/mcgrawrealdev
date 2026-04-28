<?php
/**
 * Custom functions added to current project
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Traffix Theme
 * @since 1.0.0
 */

function glide_posts_add_rewrite_rules( $wp_rewrite ) {
    $new_rules = array(
        'resources/page/([0-9]{1,})/?$' => 'index.php?post_type=post&paged=' . $wp_rewrite->preg_index( 1 ),
        'resources/([^/]+)/?$'          => 'index.php?post_type=post&name=' . $wp_rewrite->preg_index( 1 ),
    );
    
    $wp_rewrite->rules = $wp_rewrite->rules + $new_rules; 
    
    return $wp_rewrite->rules;
}
add_action( 'generate_rewrite_rules', 'glide_posts_add_rewrite_rules' );

function isValidString( $s ) {
	$pattern = '/\?p=\d+/';
	return preg_match( $pattern, $s ) === 1;
}

remove_action( 'wp_head', 'rel_canonical' );


/**
 * Fix canonical URLs:
 * - Prevent duplicate /page/2/page/2 issue.
 * - When multiple filters exist, only include ONE allowed parameter.
 */
add_filter('wpseo_canonical', function ($canonical) {

	global $wp;

	// Base URL without query parameters
	$base_url = home_url(add_query_arg(array(), $wp->request));

	// Pagination
	$paged = (int) get_query_var('paged');

	// Allowed parameters in correct priority order
	$allowed_params = array('category');

	// Get only allowed params from request
	$query_args = array_intersect_key($_GET, array_flip($allowed_params));

	// ---- KEEP ONLY ONE PARAMETER ----
	$single_param = array();
	foreach ($allowed_params as $key) {
		if (isset($query_args[$key])) {
			$single_param[$key] = sanitize_text_field(wp_unslash($query_args[$key]));
			break; // stop after first found parameter
		}
	}

	// Build canonical
	$canonical_url = $base_url;

	// Add pagination if needed
	if ($paged > 1) {
		if (! preg_match('#/page/[0-9]+/?$#', $canonical_url)) {
			$canonical_url = trailingslashit($canonical_url) . 'page/' . $paged . '/';
		}
	}

	// Add the ONE parameter
	if (! empty($single_param)) {
		$canonical_url = add_query_arg($single_param, $canonical_url);
	}

	return trailingslashit($canonical_url);
});

add_filter('wpseo_robots', 'yoast_noindex_pagination_and_query_params');

function yoast_noindex_pagination_and_query_params($robots)
{
	$paged = get_query_var('paged') ? intval(get_query_var('paged')) : 1;

	// Always noindex paginated pages (page 2, 3, 4, etc.)
	if ($paged > 1) {
		return 'noindex,follow';
	}

	// Check if URL has any query parameters
	// Get all query parameters
	$query_params = $_GET;

	// Remove WordPress core parameters that should be ignored
	$ignored_params = array('page_id', 'p', 'post_type', 'preview', 'preview_id', 'preview_nonce');

	foreach ($ignored_params as $param) {
		unset($query_params[$param]);
	}

	// If there are any remaining query parameters, noindex the page
	if (!empty($query_params)) {
		return 'noindex,follow';
	}

	return $robots;
}
