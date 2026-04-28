<?php
/**
 * Custom functions added to all projects
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

namespace BaseTheme\Settings;

/**
 * Template Class For Theme Settings
 *
 * Template Class
 *
 * @category Setting_Class
 * @package  McGraw Realtors
 */
class WP_Theme_Settings {
	/**
	 * Define class Constructor
	 **/
	public function __construct() {
		add_filter( 'upload_mimes', array( $this, 'svg_upload_support' ) );
		add_filter( 'login_headerurl', array( $this, 'login_logo_url' ) );
		add_filter( 'gform_tabindex', array( $this, 'change_tabindex' ), 10, 2 );
		add_filter( 'wp_nav_menu_objects', array( $this, 'first_last_menu_classes' ) );
		add_filter( 'get_the_archive_title', array( $this, 'theme_archive_title' ) );

		add_action( 'login_head', array( $this, 'login_logo' ) );
		add_action( 'wp_head', array( $this, 'viewport' ) );

		add_filter( 'body_class', array( $this, 'add_custom_body_class' ) );

		add_filter( 'post_thumbnail_html', array( $this, 'post_thumbnail_fallback' ), 15, 5 );
		add_filter( 'wp_get_attachment_image', array( $this, 'wp_get_attachment_image_callback' ), 15, 5 );

		// Ensure image alt and title attributes are set
		add_filter( 'wp_get_attachment_image_attributes', array( $this, 'ensure_image_alt_and_title' ), 10, 2 );

		// Hook into ACF options page save action
		add_action('acf/options_page/save', array($this, 'my_acf_save_options_page'), 10, 2);

		// Hook add aria-label and role attributes
		add_filter('nav_menu_link_attributes', array($this, 'add_menu_item_attributes'), 10, 3);

		// Clean titles in WP Admin list tables
		add_filter( 'the_title', [ $this, 'filter_sanitized_admin_title' ], 10, 1 );

		// Disable REST API for non-admins
        add_filter( 'rest_authentication_errors', [ $this, 'disable_rest_for_non_admins' ] );


	}

	/**
     * Completely disable REST API for non-admins.
     */
    public function disable_rest_for_non_admins( $result ) {
        // Allow REST API access for logged-in administrators
        if ( is_user_logged_in() && current_user_can( 'administrator' ) ) {
            return $result;
        }

        // Block REST API for everyone else
        return new \WP_Error(
            'rest_forbidden',
            esc_html__( 'REST API is disabled.', 'mcgraw_realtors' ),
            [ 'status' => 403 ]
        );
    }
	
	/**
	 * Sanitize WP Admin + ACF relationship titles.
	 */
	public function filter_sanitized_admin_title( $title, $post = null, $field = null, $post_id = null ) {

		if ( ! is_admin() ) {
			return $title;
		}

		$title = html_entity_decode( $title );
		$title = preg_replace( '/<br\s*\/?>/i', ' ', $title );
		return wp_strip_all_tags( $title );
	}


	/**
	 * Handle ACF save action and purge cache. 
	 *
	 * @param int    $post_id Post ID.
	 * @param string $menu_slug Menu slug.
	 */
	public function my_acf_save_options_page($post_id, $menu_slug)
	{
		// Make sure the wpecommon class exists and is accessible.
		if (class_exists('\wpecommon')) {
			// Call the static method to purge Varnish cache.
			\wpecommon::purge_varnish_cache($post_id);
		} else {
			error_log('Class wpecommon not found.');
		}
	}

	/**
	 * Add Svg to default mime types
	 *
	 * @param array $mimes is the mime type in WordPress.
	 *
	 * @return array
	 */
	public function svg_upload_support( $mimes ) {
		$mimes['svg'] = 'image/svg+xml';
		return $mimes;
	}

	/**
	 * Remove default WordPress login logo link & set it to homepage of site
	 *
	 * @param string $url is logo url.
	 *
	 * @return url
	 */
	public function login_logo_url( $url ) {
		return '"' . home_url() . '"';
	}

	/**
	 * Add viewport meta tag in head
	 *
	 *  @return void
	 */
	public function viewport() {
		echo '
			<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		';
	}

	/**
	 * Set Tabindex For Gravity Form
	 *
	 *  @param string $tabindex .
	 *  @param string $form .
	 *
	 *  @return number
	 */
	public function change_tabindex( $tabindex, $form ) {
		return 10;
	}

	/**
	 * First and last menu item classes
	 *
	 *  @param string $items is menu item.
	 *
	 *  @return object
	 */
	public function first_last_menu_classes( $items ) {
		if ( $items ) {
			$items[1]->classes[]                 = 'first-menu-item';
			$items[ count( $items ) ]->classes[] = 'last-menu-item';
			return $items;
		}
		return $items;
	}


	/**
	 * Custom logo for WordPress login screen
	 *
	 * This function replaces the default WordPress logo on the login with website logo.
	 */
	public function login_logo() {
		$bst_var_header_logo = get_field( 'bst_var_header_logo', 'option' );

		if ( empty( $bst_var_header_logo ) ) {
			return; // Nothing to output
		}
		$logo_url = wp_get_attachment_image_url( $bst_var_header_logo, 'admin-landscape' );

		if ( empty( $logo_url ) ) {
			return;
		}
		echo '
			<style type="text/css">
				.login h1 a {
					background-image: url("' . esc_url( $logo_url ) . '") !important;
					background-position: center center;
					color:rgba(0, 0, 0, 0);
					background-size: contain;
					height: 80px;
					width: 80%;
					outline: 0;
				}
			</style>
		';
	}

	/**
	 * Function to remove the starting words from the_archive_title()
	 *
	 * E.g. from Category : Dallas Neighborhoods => Dallas Neighborhoods
	 *
	 * @param string $title is the title of template.
	 *
	 *  @return string
	 */
	public function theme_archive_title( $title ) {
		if ( is_category() ) {
			$title = single_cat_title( '', false );
		} elseif ( is_tag() ) {
			$title = single_tag_title( '', false );
		} elseif ( is_author() ) {
			$title = get_the_author_meta( 'display_name' );
		} elseif ( is_post_type_archive() ) {
			$title = post_type_archive_title( '', false );
		} elseif ( is_tax() ) {
			$title = single_term_title( '', false );
		}

		return $title;
	}

	/**
	 * Add custom class to single based on post type for styling.
	 *
	 * @param array $classes list of body classes.
	 *
	 * @return array
	 */
	public function add_custom_body_class( $classes ) {
		if ( is_single() ) {
			$classes[] = get_post_type() . '-detail-single';
		}
		return $classes;
	}

	/**
	 * Function to make size full a warning.
	 *
	 * @param string $html HTML of the image tag.
	 * @param int    $post_thumbnail_id thumbnail id.
	 * @param string $size thumbnail size.
	 * @param string $icon thumbnail icon.
	 * @param array  $attr array of image attributes.
	 *
	 * @return string
	 */
	public function wp_get_attachment_image_callback($html, $attachment_id, $size, $icon) {
		// Warn if size is 'full'
		if ($size === 'full') {
			trigger_error('You cannot use full as a size', E_USER_WARNING);
		}
		$mime = get_post_mime_type($attachment_id);
		if ($mime === 'image/svg+xml') {
			// Use regex to find <img> tag
			if (preg_match('/<img[^>]+>/', $html, $matches)) {
				$img_tag = $matches[0];
	
				// Remove existing width and height
				$img_tag = preg_replace('/\s(width|height)="[^"]*"/', '', $img_tag);
	
				// Add width="100%" and height="100%"
				$img_tag = str_replace('<img', '<img width="100%" height="100%"', $img_tag);
	
				// Get attachment title
				$title = get_the_title($attachment_id);
	
				// Remove existing title and alt
				$img_tag = preg_replace('/\s*title="[^"]*"/', '', $img_tag);
				$img_tag = preg_replace('/\s*alt="[^"]*"/', '', $img_tag);
	
				// Add title
				$img_tag = preg_replace('/<img/', '<img title="' . esc_attr($title) . '"', $img_tag);

				if (!preg_match('/alt="/', $img_tag)) {
					$img_tag = preg_replace('/<img/', '<img alt="' . esc_attr($title) . '"', $img_tag);
				}
				if (!preg_match('/title="/', $img_tag)) {
					$img_tag = preg_replace('/<img/', '<img title="' . esc_attr($title) . '"', $img_tag);
				}
	
				// Check if alt is empty in image meta
				$alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
				if (empty($alt)) {
					$alt = $title;
				}
	
				// Add alt attribute
				$img_tag = preg_replace('/<img/', '<img alt="' . esc_attr($alt) . '"', $img_tag);
	
				// Replace modified tag in original HTML
				$html = $img_tag;
			}
		}
	
		return $html;
	}

	/**
	 * Ensure every image has an alt and title attribute.
	 *
	 * @param array  $attr       Image attributes.
	 * @param object $attachment Attachment object.
	 *
	 * @return array
	 */
	public function ensure_image_alt_and_title( $attr, $attachment ) {

		// If alt or title are missing, generate them from file name.
		if ( empty( $attr['alt'] ) || empty( $attr['title'] ) ) {
			$file = get_attached_file( $attachment->ID );

			if ( $file ) {
				$name     = pathinfo( $file, PATHINFO_FILENAME );
				$fallback = ucwords( str_replace( array( '-', '_' ), ' ', $name ) );

				if ( empty( $attr['alt'] ) ) {
					$attr['alt'] = $fallback;
				}

				if ( empty( $attr['title'] ) ) {
					$attr['title'] = $fallback;
				}
			}
		}

		return $attr;
	}
	/**
	 * Function to make size full a warning.
	 *
	 * @param string $html HTML of the image tag.
	 * @param int    $post_id thumbnail icon.
	 * @param int    $post_thumbnail_id thumbnail id.
	 * @param string $size thumbnail size.
	 * @param array  $attr array of image attributes.
	 *
	 * @return string
	 */
	public function post_thumbnail_fallback( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
		if ( 'full' === $size ) {
			trigger_error( 'You cannot use full as a size', E_USER_WARNING );
		}
		return $html;
	}

	/**
	 * Add aria-label and role attributes to menu items.
	 *
	 * @param array  $atts  The attributes of the menu item.
	 * @param object $item  The menu item object.
	 * @param array  $args  The arguments passed to `wp_nav_menu()`.
	 * @return array  The modified attributes.
	 */
	public static function add_menu_item_attributes($atts, $item, $args)
	{
		$atts['role'] = 'menuitem';
		$atts['aria-label'] = esc_attr($item->title);
		if (in_array('menu-item-has-children', $item->classes)) {
			$atts['aria-haspopup'] = 'true';
			$atts['aria-expanded'] = 'false';
		}
		return $atts;
	}

}
new WP_Theme_Settings();