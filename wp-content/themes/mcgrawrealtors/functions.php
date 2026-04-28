<?php
/**
 * Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * Please note that missing files will produce a fatal error.
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

if ( ! defined( 'BASETHEME_BLOCK_DIR' ) ) {
	define( 'BASETHEME_BLOCK_DIR', __DIR__ . '/blocks' );
}

$bst_folder_includes = bst_includes( __DIR__ . '/includes/classes' );
/**
 * Checks if any file have error while including it.
 */
foreach ( $bst_folder_includes as $bst_folders ) {
	foreach ( $bst_folders as $bst_file ) {
		$bst_filepath = locate_template( str_replace( __DIR__ . '/', '', $bst_file ) );
		if ( file_exists( $bst_filepath ) ) {
			require_once $bst_filepath;
		} else {
			echo 'Unable to load configuration file ' . esc_html( basename( $bst_file ) ) . ' please check file name in functions.php in your current active theme.';
		}
	}
}
/**
 * Get folder Dir
 *
 * @param string $directory Folder dir path.
 */
function bst_includes( $directory ) {
	$folders = array();

	// Get all files and folders in the specified directory.
	$items = scandir( $directory );

	// Iterate through each item.
	foreach ( $items as $item ) {
		$full_path = $directory . '/' . $item;

		// Check if the item is a directory and not '.' or '..'.
		if ( is_dir( $full_path ) && '.' !== $item && '..' != $item ) {
			$folders[ $item ] = glob( __DIR__ . '/includes/classes/' . $item . '/*.php' );
		}
		
	}
	$folders['other'] = array(
		__DIR__ . '/includes/project.php',
	);

	return $folders;
}

/**
 * Define default image constant for the theme
 * This checks if a custom default image is set in theme options,
 * otherwise uses the default image from theme directory
 */
if (!defined('BASETHEME_DEFAULT_IMAGE')) {
	// Get theme defaults including post ID, fields, and option fields
	list($bst_var_post_id, $bst_fields, $bst_option_fields) = BaseTheme::defaults();

	// ✅ Safe check for array and key existence
	if (
		is_array($bst_option_fields)
		&& !empty($bst_option_fields['bst_var_theme_default_image'])
	) {
		// Use custom default image from theme options
		define('BASETHEME_DEFAULT_IMAGE', $bst_option_fields['bst_var_theme_default_image']);
	} else {
		// Use fallback default image from theme directory
		define(
			'BASETHEME_DEFAULT_IMAGE',
			esc_url(get_template_directory_uri()) . '/assets/src/images/default-image.webp'
		);
	}
}

/**
 * Adding a new field for Office CPT posts per page in settings - Reading.
 */
function add_office_posts_per_page_setting() {

	// Register new setting.
	register_setting(
		'reading',
		'office_posts_per_page',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'absint',
			'default'           => 18,
		)
	);

	// Add field to Reading page.
	add_settings_field(
		'office_posts_per_page',
		'Office posts show at most',
		'office_posts_per_page_callback',
		'reading',
		'default'
	);
}
add_action( 'admin_init', 'add_office_posts_per_page_setting' );

/**
 * Render the Office posts per page field.
 */
function office_posts_per_page_callback() {

	$value = get_option( 'office_posts_per_page', 18 );

	echo '<input type="number" name="office_posts_per_page" value="' . esc_attr( $value ) . '" class="small-text" min="1" />';
	echo '<p class="description">Number of Office posts to display per page.</p>';
}

/**
 * AJAX callback for Offices pagination.
 */
function bst_filter_offices() {

	check_ajax_referer( 'ajax_nonce', 'nonce' );

	$paged = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;

	$query = new WP_Query(
		array(
			'post_type'      => 'office',
			'posts_per_page' => get_option( 'office_posts_per_page', 18 ),
			'paged'          => $paged,
		)
	);

	ob_start();

	if ( $query->have_posts() ) :
		while ( $query->have_posts() ) :
			$query->the_post();
			get_template_part( 'partials/content', 'archive-office' );
		endwhile;
	else :
		echo '<p class="office-grid__empty">No offices found.</p>';
	endif;

	wp_reset_postdata();
	$html = ob_get_clean();

	$pagination = '';
	if ( class_exists( 'BaseTheme' ) && $query->max_num_pages > 1 ) {
		ob_start();
		BaseTheme::ajax_pagination( $query->max_num_pages, $paged, 2 );
		$pagination = ob_get_clean();
	}

	wp_send_json_success(
		array(
			'html'       => $html,
			'pagination' => $pagination,
		)
	);
}
add_action( 'wp_ajax_filter_offices', 'bst_filter_offices' );
add_action( 'wp_ajax_nopriv_filter_offices', 'bst_filter_offices' );

/**
 * Adding a new field for City CPT posts per page in settings - Reading.
 */
function add_city_posts_per_page_setting() {

	register_setting(
		'reading',
		'city_posts_per_page',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'absint',
			'default'           => 0,
		)
	);

	add_settings_field(
		'city_posts_per_page',
		'City posts show at most',
		'city_posts_per_page_callback',
		'reading',
		'default'
	);
}
add_action( 'admin_init', 'add_city_posts_per_page_setting' );

/**
 * Render the City posts per page field.
 */
function city_posts_per_page_callback() {

	$value = get_option( 'city_posts_per_page', 0 );
	$value = ! empty( $value ) ? $value : '';

	echo '<input type="number" name="city_posts_per_page" value="' . esc_attr( $value ) . '" class="small-text" min="1" />';
	echo '<p class="description">Number of City posts to display per page. Leave empty to use the default Posts page size.</p>';
}

/**
 * AJAX callback for Cities pagination.
 */
function bst_filter_cities() {

	check_ajax_referer( 'ajax_nonce', 'nonce' );

	$paged               = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
	$bst_posts_per_page  = get_option( 'city_posts_per_page' );
	$bst_posts_per_page  = ! empty( $bst_posts_per_page ) ? absint( $bst_posts_per_page ) : (int) get_option( 'posts_per_page', 10 );

	$query = new WP_Query(
		array(
			'post_type'      => 'city',
			'post_status'    => 'publish',
			'posts_per_page' => $bst_posts_per_page,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'paged'          => $paged,
		)
	);

	ob_start();

	if ( $query->have_posts() ) :
		while ( $query->have_posts() ) :
			$query->the_post();
			get_template_part( 'partials/content', 'cities-list' );
		endwhile;
	else :
		echo '<p class="city-grid__empty">No cities found.</p>';
	endif;

	wp_reset_postdata();
	$html = ob_get_clean();

	$pagination = '';
	if ( class_exists( 'BaseTheme' ) && $query->max_num_pages > 1 ) {
		ob_start();
		BaseTheme::ajax_pagination( $query->max_num_pages, $paged, 2 );
		$pagination = ob_get_clean();
	}

	wp_send_json_success(
		array(
			'html'       => $html,
			'pagination' => $pagination,
		)
	);
}
add_action( 'wp_ajax_filter_cities', 'bst_filter_cities' );
add_action( 'wp_ajax_nopriv_filter_cities', 'bst_filter_cities' );
