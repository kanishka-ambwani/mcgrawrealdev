<?php
/**
 * Custom related functions
 *
 * @link
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

namespace BaseTheme\Custom;

/**
 * Template Class For Custom
 *
 * Template Class
 *
 * @category Setting_Class
 * @package  McGraw Realtors
 */
class WP_Theme_Custom extends \Boilerplate
{



	/**
	 * Define class Constructor
	 **/
	public function __construct()
	{

	}
	/**
	 * Get best available YouTube thumbnail (no blur)
	 *
	 * @param string $youtube_id
	 * @return string
	 */
	public static function get_best_youtube_thumbnail( $youtube_id ) {
		if ( empty( $youtube_id ) ) {
			return '';
		}

		$base = 'https://img.youtube.com/vi/' . $youtube_id . '/';

		$thumbnails = [
			'maxresdefault.jpg',
			'sddefault.jpg',
			'hqdefault.jpg',
			'mqdefault.jpg',
		];

		foreach ( $thumbnails as $thumb ) {
			$response = wp_remote_head( $base . $thumb );

			if ( is_wp_error( $response ) ) {
				continue;
			}

			$code = wp_remote_retrieve_response_code( $response );
			if ( 200 === $code ) {
				return $base . $thumb;
			}
		}

		return '';
	}
	
	/**
	 * Helper function that builds block title from ACF Block title object
	 *
	 * @param object $object is a acf block title object.
	 * @param string $classes are the string of classes of acf block title.
	 *
	 * @return string
	 */

	public static function headline_check($object)
	{
		if (empty($object) || (!is_array($object) && !is_object($object))) {
			return null;
		}

		$title_text = '';

		// Loop through the array to find the keys ending with '_title'
		foreach ($object as $key => $value) {
			if (preg_match('/_title$/', $key)) {
				$title_text = $value;
			}
		}

		return $title_text;
	}
	/**
	 * Helper function that builds button from ACF Block title object
	 *
	 * @param object $object is a acf block title object.
	 * @param string $classes are the string of classes of acf block title.
	 *
	 * @return string
	 */

	public static function headline($object, $classes = '')
	{
		if (empty($object) || (!is_array($object) && !is_object($object))) {
			return null;
		}

		$title_text = '';
		$title_tag = 'h2'; // Default tag if not found

		// Loop through the array to find the keys ending with '_title' and '_title_tag'
		foreach ($object as $key => $value) {
			if (preg_match('/_title$/', $key)) {
				$title_text = $value;
			} elseif (preg_match('/_title_tag$/', $key)) {
				$title_tag = $value;
			}
		}

		if ($title_text) {
			$html = '<';
			$html .= esc_html($title_tag);
			$html .= ' class="' . $classes . '"';
			$html .= '>';
			$html .= html_entity_decode($title_text);
			$html .= '</';
			$html .= esc_html($title_tag);
			$html .= '>';
			return $html;
		}
		return null;
	}


	/**
	 * Helper function that builds button from ACF link object
	 *
	 * @param object $object is a acf button object.
	 * @param string $classes are the string of classes of acf button.
	 *
	 * @return string
	 */
	public static function button($object, $classes = '', $icon = '', $path = 'path', $icon_position = 'left')
	{
		if (is_array($object) && isset($object['url']) && !empty($object['url'])) {
			$title = $object['title'] ? $object['title'] : 'Learn More';
			if ($path == 'path' && $icon != '') {
				$icon = '<img src="' . $icon . '" alt="' . $title . '">';
			}
			$link = '';
			$link = "<a href='" . esc_url($object['url']) . "'";
			$link .= " title='" . esc_html($title) . "'";
			$link .= " role='" . 'button' . "'";
			$link .= " aria-label='" . esc_html($title) . "'";
			$link .= " data-text='" . esc_html($title) . "'";
			if ('' !== $object['target'] && null !== $object['target']) {
				$link .= " target='" . $object['target'] . "'";
			}
			if ('' !== $classes) {
				$link .= " class='" . $classes . "'";
			}
			$link .= '>';
			if ($icon_position == 'left') {
				$link .= $icon;
			}
			$link .= esc_html($title);
			if ($icon_position == 'right') {
				$link .= $icon;
			}
			$link .= '</a>';
			return $link;
		}
		return null;
	}

	/**
	 * Excerpt Function
	 *
	 * @param number $count is a number of words needed in the excerpt
	 *
	 * Function used to create custom excerpt.
	 */
	public static function excerpt($count)
	{
		global $post;
		if (has_excerpt()) {

			$excerpt = get_the_excerpt();
			$excerpt = wp_strip_all_tags($excerpt);
			$excerpt = substr($excerpt, 0, $count);
			$excerpt = substr($excerpt, 0, strripos($excerpt, ' '));
			$excerpt = $excerpt . ' ...';
			$excerpt = $excerpt;
			return $excerpt;
		}
		return '';
	}


	/**
	 * Excerpt with no read more option
	 *
	 * Function used to create custom excerpt.
	 *
	 * @param number $count is a number of words needed in the excerpt.
	 *
	 * @return string
	 */
	public static function excerpt_nomore($count)
	{
		global $post;
		if (has_excerpt()) {
			$excerpt = get_the_excerpt();
			$excerpt = wp_strip_all_tags($excerpt);
			$excerpt = substr($excerpt, 0, $count);
			$excerpt = substr($excerpt, 0, strripos($excerpt, ' '));
			$excerpt = $excerpt;
			return $excerpt;
		}
		return '';
	}

	/**
	 * Youtube id handler.
	 *
	 * Possible Combination are following.
	 *
	 * https://youtu.be/osCyC2whgW8
	 * https://www.youtube.com/watch?v=osCyC2whgW8
	 * https://www.youtube.com/embed/osCyC2whgW8
	 *
	 * @param string $url facebook url.
	 *
	 * @return string
	 */
	public static function youtube_id($url)
	{
		if (str_contains($url, 'youtu.be')) {
			$youtube_id = explode('/', $url)[count(explode('/', $url)) - 1];
		} elseif (str_contains($url, 'youtube.com') && str_contains($url, 'watch')) {
			$youtube_id = explode('=', $url)[1];
		} elseif (str_contains($url, 'youtube.com') && str_contains($url, 'embed')) {
			$youtube_id = explode('/', $url)[count(explode('/', $url)) - 1];
		} else {
			$youtube_id = 0;
		}
		return $youtube_id;
	}

	/**
	 * Youtube url handler.
	 *
	 * Possible Combination are following.
	 *
	 * https://youtu.be/osCyC2whgW8
	 * https://www.youtube.com/watch?v=osCyC2whgW8
	 * https://www.youtube.com/embed/osCyC2whgW8
	 *
	 * @param string $url facebook url.
	 *
	 * @return string
	 */
	public static function youtube_url($url)
	{
		if (0 === self::youtube_id($url)) {
			$youtube_url = 'Wrong Url';
		} else {
			$youtube_url = 'https://www.youtube.com/watch?v=' . self::youtube_id($url);
		}
		return $youtube_url;
	}

	/**
	 * Advance Video field output
	 *
	 * Possible Combination are following.
	 *
	 * @param array $video facebook url.
	 *
	 * @return string
	 */
	public static function advance_video($video)
	{
		return '';
	}

	/**
	 * Output advance form acf field data.
	 *
	 * @param array $form facebook url.
	 *
	 * @return string
	 */
	public static function advance_form($form)
	{
		$bst_form_provider = $form['form_provider'] ?? null;
		if ('gform' === $form['form_provider']) {
			$bst_gform = $form['gform'] ?? null;
			if ($bst_gform) {
				echo do_shortcode('[gravityform id="' . $bst_gform . '" title=false description=false ajax=true]');
			}
		} else {
			$bst_hubspot = $form['hubspot'] ?? null;
			if ($bst_hubspot) {
				echo html_entity_decode($bst_hubspot);
			}
		}
		return '';
	}
	/**
	 * Recursive sanitation for an array
	 *
	 * @param array $array array data.
	 *
	 * @return mixed
	 */
	public static function recursive_sanitize_text_field($array)
	{
		foreach ($array as $key => &$value) {
			if (is_array($value) || is_object($value)) {
				$value = self::recursive_sanitize_text_field($value);
			} else {
				$value = sanitize_text_field($value);
			}
		}

		return $array;
	}


	/**
	 * Pagination Function
	 *
	 * The pagination function to display pagination on any archive page
	 *
	 * @param number $pages are total number of pages.
	 * @param number $range is a range of pagination.
	 *
	 * @return void
	 */
	public static function pagination($pages = '', $range = 2) {
		$showitems = ($range * 2) + 1;
		$paged = (get_query_var('paged')) ? absint(get_query_var('paged')) : 1;
	
		if ('' === $pages) {
			global $wp_query;
			$pages = $wp_query->max_num_pages;
			if (!$pages) {
				$pages = 1;
			}
		}
	
		if ($pages <= 1) return;
	
		echo '<nav class="pagination-container" role="navigation" aria-label="Pagination Navigation">';
	
		// Desktop Pagination
		echo '<div class="desktop-pages">';
	
		// Prev Arrow
		if ($paged > 1) {
			echo '<div class="arrow-btn prev"><a class="site-btn" href="' . esc_url(get_pagenum_link($paged - 1)) . '" rel="prev">Previous</a></div>';
		} else {
			echo '<div class="arrow-btn prev disabled"><span class="site-btn">Previous</span></div>';
		}
	
		// Page Buttons
		echo '<div class="pagination-list" role="list">';
		$ellipsis = false;
		for ($i = 1; $i <= $pages; $i++) {
			if ($i == 1 || $i == $pages || ($i >= $paged - $range && $i <= $paged + $range)) {
				$active = ($paged == $i) ? 'active' : '';
				$current_attr = ($paged == $i) ? ' aria-current="page"' : '';
				echo '<a class="page-btn ' . $active . '" href="' . esc_url(get_pagenum_link($i)) . '"' . $current_attr . '>' . esc_html($i) . '</a>';
				$ellipsis = true;
			} elseif ($ellipsis) {
				echo '<span class="dots" aria-hidden="true">...</span>';
				$ellipsis = false;
			}
		}
		echo '</div>';
	
		// Next Arrow
		if ($paged < $pages) {
			echo '<div class="arrow-btn next"><a class="site-btn" href="' . esc_url(get_pagenum_link($paged + 1)) . '" rel="next">Next</a></div>';
		} else {
			echo '<div class="arrow-btn next disabled"><span class="site-btn">Next</span></div>';
		}
	
		echo '</div>'; // end .desktop-pages	
		echo '</nav>'; // end .pagination-container
	}

	/**
	 * AJAX + SEO Pagination (Pretty URLs + working range + ellipsis)
	 *
	 * @param int $pages Total pages.
	 * @param int $current_page Current active page.
	 * @param int $range Visible range around current page.
	 * @return void
	 */
	public static function ajax_pagination( $pages = 1, $current_page = 1, $range = 2 ) {

		if ( $pages <= 1 ) return;

		$base_path = preg_replace( '#/page/\d+/?$#', '', $GLOBALS['wp']->request );
		$base_url  = home_url( trailingslashit( $base_path ) );
		$prev_icon = get_template_directory_uri() . '/assets/src/images/pagination-arrow-prev.svg';
		$next_icon = get_template_directory_uri() . '/assets/src/images/pagination-arrow-next.svg';

		echo '<nav class="ajax-pagination" role="navigation" aria-label="Pagination Navigation">';
		echo '<div class="pagination-list">';

		/* PREV */
		$prev       = max( 1, $current_page - 1 );
		$prev_class = ( $current_page <= 1 ) ? 'arrow-btn arrow-btn-prev disabled' : 'arrow-btn arrow-btn-prev';
		$prev_link  = ( 1 === $prev ) ? $base_url : $base_url . 'page/' . $prev . '/';

		echo '<a href="' . esc_url( $prev_link ) . '" id="desktopPrev" class="' . esc_attr( $prev_class ) . '" data-page="' . esc_attr( $prev ) . '"' . ( $current_page > 1 ? ' rel="prev"' : '' ) . '>';
		echo '<img class="arrow-img" src="' . esc_url( $prev_icon ) . '" alt="" />';
		echo '</a>';

		/* NUMBERS */
		echo '<div class="pagination">';

		$ellipsis = false;

		for ( $i = 1; $i <= $pages; $i++ ) {

			if (
				$i == 1 ||
				$i == $pages ||
				( $i >= $current_page - $range && $i <= $current_page + $range )
			) {

				$active = ( $i == $current_page ) ? 'active' : '';
				$link   = ( 1 === $i ) ? $base_url : $base_url . 'page/' . $i . '/';

				echo '<a class="page-btn ' . esc_attr( $active ) . '" href="' . esc_url( $link ) . '" data-page="' . esc_attr( $i ) . '"' . ( $i === $current_page + 1 ? ' rel="next"' : '' ) . ( $i === $current_page ? ' aria-current="page"' : '' ) . '>' . esc_html( $i ) . '</a>';

				$ellipsis = false;

			} else {
				if ( ! $ellipsis ) {
					echo '<span class="dots">...</span>';
					$ellipsis = true;
				}
			}
		}

		echo '</div>';

		/* NEXT */
		$next       = min( $pages, $current_page + 1 );
		$next_class = ( $current_page >= $pages ) ? 'arrow-btn arrow-btn-next disabled' : 'arrow-btn arrow-btn-next';
		$next_link  = ( 1 === $next ) ? $base_url : $base_url . 'page/' . $next . '/';

		echo '<a href="' . esc_url( $next_link ) . '" id="desktopNext" class="' . esc_attr( $next_class ) . '" data-page="' . esc_attr( $next ) . '"' . ( $current_page < $pages ? ' rel="next"' : '' ) . '>';
		echo '<img class="arrow-img" src="' . esc_url( $next_icon ) . '" alt="" />';
		echo '</a>';

		echo '</div>';
		echo '</nav>';
	}



	/**
	 * Return sanitized string with HTML entities decoded.
	 *
	 * @param mixed $input Input to decode. Can be any type.
	 * @return string Sanitized and decoded string.
	 */
	public static function html_entity_remove($input)
	{
		// Ensure input is a string, default to an empty string if null or invalid.
		$string = $input ?? '';  // Null coalescing operator to handle null values.

		// Decode HTML entities and sanitize text.
		return sanitize_text_field(wp_kses_post(html_entity_decode($string, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
	}

	/**
	 * Fallback function for menus
	 *
	 * @return void
	 */
	public static function nav_fallback()
	{

		if (is_user_logged_in()) {
			?>
			<ul>
				<li> <?php echo esc_html__('Go to admin area to create navigation menu', 'mcgraw_realtors'); ?></li>
			</ul>
			<?php
		}
	}

	/**
	 * A Function that check if post exist then print class;
	 *
	 * @param string $class post class.
	 *
	 * @return void
	 */
	public static function have_post_class($class)
	{
		if (have_posts()) {
			echo esc_html($class);
		}
	}

	/**
	 * A Function that check if site is live of not
	 *
	 * @return boolean
	 */
	public static function if_live()
	{

		if ('local' === wp_get_environment_type()) {
			return false;
		} elseif ('development' === wp_get_environment_type()) {
			return false;
		} elseif ('staging' === wp_get_environment_type()) {
			return false;
		} elseif ('production' === wp_get_environment_type()) {
			return true;
		} else {
			return false;
		}
	}

	/**
	 * Defaults For Theme.
	 *
	 * @param string $item_id ID of the item.
	 * @return array Array of $post_id, $fields, $option_fields, $queried_object.
	 */
	public static function defaults($item_id = null)
	{
		if ($item_id) {
			$post_id = $item_id;
		} else {

			$post_id = get_the_ID();
			if (is_home()) {
				$post_id = get_option('page_for_posts');
			}
		}
		$queried_object = get_queried_object();
		$option_fields = self::get_fields_escaped('option');
		$fields = self::get_fields_escaped($post_id);

		return array($post_id, $fields, $option_fields, $queried_object);
	}

	/**
	 * Helper function to get escaped field from ACF
	 * and also normalize values.
	 *
	 * @param string $field_key is the acf key name.
	 * @param string $escape_method is the method of escaping html.
	 *
	 * @return mixed
	 */
	public static function get_fields_escaped($field_key, $escape_method = 'esc_html')
	{
		$field = '';
		if (function_exists('get_fields')) {
			$field = get_fields($field_key);
		}
		/* Check for null and falsy values and always return space */
		if (false === $field || null === $field) {
			$field = '';
		}

		/* Handle arrays */
		if (is_array($field) || is_object($field)) {
			$field_escaped = array();
			foreach ($field as $key => $value) {
				if (is_array($value) || is_object($value)) {
					$field_escaped[$key] = self::get_sub_field_escaped($value, $escape_method);
				} else {
					$field_escaped[$key] = self::if_exist((null === $escape_method) ? $value : self::keep_types($value, $escape_method($value)));
					// $field_escaped[$key] =   esc_html($value);
				}
			}
			return $field_escaped;
		} else {
			return self::if_exist((null === $escape_method) ? $field : self::keep_types($field, $escape_method($field)));
		}
	}

	/**
	 * Helper function to get escaped field for a sub-field from ACF inside a parent
	 * and also normalize values.
	 *
	 * @param string $parent is the acf key name.
	 * @param string $escape_method is the method of escaping html.
	 *
	 * @return mixed
	 */
	private static function get_sub_field_escaped($parent = null, $escape_method = 'esc_html')
	{
		$field = $parent;
		/* Check for null and falsy values and always return space */
		if (false === $field || null === $field) {
			$field = '';
		}

		/* Handle arrays */
		if (is_array($field) || is_object($field)) {
			$field_escaped = array();
			foreach ($field as $key => $value) {
				if (is_array($value) || is_object($value)) {
					if (is_object($value)) {
						$obj = new \stdClass();

						foreach ($value as $obj_k => $obj_v) {

							$obj->$obj_k = self::if_exist((null === $escape_method) ? $obj_v : self::keep_types($obj_v, $escape_method($obj_v)));
						}
						$field_escaped[$key] = $obj;
					} else {
						$field_escaped[$key] = self::get_sub_field_escaped($value, $escape_method);
					}
				} else {

					$field_escaped[$key] = self::if_exist((null === $escape_method) ? $value : self::keep_types($value, $escape_method($value)));
				}
			}
			return $field_escaped;
		} else {
			return self::if_exist((null === $escape_method) ? $field : self::keep_types($field, $escape_method($field)));
		}

	}

	/**
	 * Get Author data.
	 *
	 * @param int $post_id post id.
	 */
	public static function get_author_data($post_id)
	{
		$author_id = (int) get_post_field('post_author', $post_id);
		if (function_exists('get_field')) {
			$avatar = get_field('bst_var_author_avatar', 'user_' . $author_id);
		}
		if (!$avatar) {
			$avatar = get_avatar_url($author_id);
		}
		// Get author name with fallback to display name.
		if (get_the_author_meta('first_name', $author_id) || get_the_author_meta('last_name', $author_id)) {
			$author_name = get_the_author_meta('first_name', $author_id) . ' ' . get_the_author_meta('last_name', $author_id);
		} elseif (get_the_author_meta('display_name', $author_id)) {
			$author_name = get_the_author_meta('display_name', $author_id);
		}
		return array($avatar, $author_name);
	}


	/**
	 * A Function that return text color based on bg color
	 *
	 * @param string $bg_color  background color.
	 *
	 * @return string
	 */
	public static function get_contrasting_text_color($bg_color)
	{
		// Remove the leading '#' if present.
		if ($bg_color) {

			if (strpos($bg_color, '#') === 0) {
				$bg_color = substr($bg_color, 1);
			}

			// Convert the hexadecimal color to RGB values.
			$r = hexdec(substr($bg_color, 0, 2));
			$g = hexdec(substr($bg_color, 2, 2));
			$b = hexdec(substr($bg_color, 4, 2));

			// Calculate the relative luminance of the color.
			$luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

			// Choose the text color based on the luminance threshold (adjust the threshold as needed).
			$text_color = $luminance > 0.5 ? '#000000' : '#ffffff';

			return $text_color;
		}
		return '#000000';
	}

	/**
	 * Register custom Gutenberg blocks category
	 *
	 *  @param array $block is a array of block styles.
	 *
	 *  @return string
	 */
	public static function convert_to_css($block)
	{
		$typography = (isset($block['style']['typography'])) ? $block['style']['typography'] : null;
		$font_sizes = array(
			'small' => '16px',
			'medium' => '18px',
			'large' => '20px',
			'x-large' => '26px',
		);
		$font_size = (isset($block['fontSize'])) ? $block['fontSize'] : null;
		$css = '';
		if ($typography) {

			foreach ($typography as $property => $value) {
				$property = preg_replace('/(?<!^)[A-Z]/', '-$0', $property);
				$css .= $property . ': ' . $value . '; ';
			}
		}
		if ($font_size) {

			$css .= 'font-size:' . $font_sizes[$font_size];
		}
		return $css;
	}

	/**
	 * Check if value exist
	 *
	 * @param mixed $value value to be checked.
	 *
	 * @return string
	 */
	public static function if_exist($value)
	{
		return (isset($value) && '' !== $value && $value) ? $value : null;
	}

	/**
	 * Retain the type value
	 *
	 * @param mixed $item value to be checked.
	 * @param mixed $value actual value that will be returned.
	 *
	 * @return mixed
	 */
	public static function keep_types($item, $value)
	{
		$type = gettype($item);
		settype($value, $type);
		return $value;
	}

	/**
	 * Echo the image attachment Image
	 *
	 * @param int     $image_id contain image the id that be echoed.
	 * @param int     $thumb_size contain the size of image.
	 * @param array   $args extra args if needed.
	 * @param boolean $hide_backup hide the backup image.
	 *
	 * @return void
	 */
	public static function the_attachment_image($image_id, $thumb_size, $args = array(), $hide_backup = false)
	{
		$alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
		$title = get_the_title($image_id);
		$desktop_thumb_size = 1000;
		$mobile_thumb_size = 400;
		if (is_array($thumb_size)) {
			list($desktop_thumb_size, $mobile_thumb_size) = $thumb_size;
		} else {
			$desktop_thumb_size = $thumb_size;
			$mobile_thumb_size = $thumb_size;
		}
		$desktop_thumb_size_with_prefix = 'thumb_' . $desktop_thumb_size;
		$mobile_thumb_size_with_prefix = 'thumb_' . $mobile_thumb_size;

		$thumb_size_with_prefix = (wp_is_mobile()) ? $mobile_thumb_size_with_prefix : $desktop_thumb_size_with_prefix;

		$args_all = array(
			'alt' => $alt,
			'title' => $title,
		);

		$args_all = array_merge($args_all, $args);

		$attachment_image = wp_get_attachment_image($image_id, $thumb_size_with_prefix, null, $args_all);
		// Check if the attachment image is empty and a backup image is provided.
		if (empty($attachment_image) && !$hide_backup) {
			// Use the backup image.
			$option_fields = self::get_fields_escaped('option');
			$default_image_id = $option_fields['crm_var_theme_default_image'] ?? null;
			$default_image = wp_get_attachment_image($default_image_id, $thumb_size_with_prefix, null, $args_all);
			if ($default_image_id) {
				echo html_entity_decode($default_image);
			} else {
				echo html_entity_decode('<img class="is-default-image" loading="lazy" src="' . BASETHEME_DEFAULT_IMAGE . '" />');
			}
		} else {
			// Output the attachment image.
			echo html_entity_decode($attachment_image);
		}
	}
	/**
	 * Echo the Post attachment Image
	 *
	 * @param int     $post_id contain image the id that be echoed.
	 * @param int     $thumb_size contain the size of image.
	 * @param array   $args extra args if needed.
	 * @param boolean $hide_backup hide the backup image.
	 *
	 * @return void
	 */
	public static function the_featured_image($post_id, $thumb_size, $args = array(), $hide_backup = false)
	{
		$post_image_id = get_post_thumbnail_id($post_id);

		if (is_array($thumb_size)) {
			list($desktop_thumb_size, $mobile_thumb_size) = $thumb_size;
		} else {
			$desktop_thumb_size = $thumb_size;
			$mobile_thumb_size = $thumb_size;
		}
		$desktop_thumb_size_with_prefix = 'thumb_' . $desktop_thumb_size;
		$mobile_thumb_size_with_prefix = 'thumb_' . $mobile_thumb_size;

		$thumb_size_with_prefix = (wp_is_mobile()) ? $mobile_thumb_size_with_prefix : $desktop_thumb_size_with_prefix;

		if ($post_image_id) {
			$args_all = array(
				'alt' => get_post_meta($post_image_id, '_wp_attachment_image_alt', true),
				'title' => get_the_title($post_image_id),
			);

			$args_all = array_merge($args_all, $args);

			$post_image = wp_get_attachment_image(
				$post_image_id,
				$thumb_size_with_prefix,
				false,
				$args_all
			);
		} else {
			if (!$hide_backup) {
				$option_fields = self::get_fields_escaped('option');
				$default_image_id = $option_fields['crm_var_theme_default_image'] ?? null;
				$default_image = wp_get_attachment_image($default_image_id, $thumb_size_with_prefix, null);
				if ($default_image_id) {
					$post_image = $default_image;
				} else {
					$post_image = '<img class="is-default-image" loading="lazy" src="' . BASETHEME_DEFAULT_IMAGE . '" />';
				}
			}
		}

		// Output the image.
		echo html_entity_decode($post_image);
	}
	/**
	 * Getting the Post Data
	 *
	 * @param array  $data title data.
	 * @param string $class_name optional class name.
	 *
	 * @return void
	 */
	public static function the_block_title($data, $class_name = '')
	{
		if (isset($data['title'])) {
			$title = $data['title'];
			$title_tag = htmlspecialchars($data['title_tag']);

			if (!empty($class_name)) {
				$sanitized_class_name = ' class="' . htmlspecialchars($class_name) . '"';
			} else {
				$sanitized_class_name = '';
			}
			$decoded_title = html_entity_decode($title);

			echo html_entity_decode("<{$title_tag}{$sanitized_class_name}>" . $decoded_title . "</{$title_tag}>");
		}
	}
	/**
	 * Check if title is not empty
	 *
	 * @param array $data title data.
	 *
	 * @return boolean
	 */
	public static function is_block_title($data)
	{
		// Check if "title" key is set and not NULL.
		return ('' !== $data['title'] && $data['title']) ? true : false;
	}

	/**
	 * Getting the Post Data
	 *
	 * @param array  $spacer spacer array.
	 * @param string $position spacer position.
	 *
	 * @return void
	 */

	public static function the_spacer($spacer, $position = '')
	{
	// Helper: normalize a value → always return int (0 if empty)
		$normalize = function ($v) {
		return ($v === '' || $v === null) ? 0 : intval($v);
		};

	// If not array → print directly
	if (!is_array($spacer)) {
		$value = $normalize($spacer);
			if ($value > 0) :
				echo "<div class='gl-s{$value}'></div>";
			endif;
		return;
	}

	// If position exists in array → print that value
	$key = "{$position}_spacer";
	if ($position !== '' && array_key_exists($key, $spacer)) {
		$value = $normalize($spacer[$key]);
			if ($value > 0) :
				echo "<div class='gl-s{$value}'></div>";
			endif;
		return;
	}

		return;
	}
 
	/**
	 * Output Social Icons.
	 *
	 * @param array $social_icons social icon array.
	 */
	public static function the_social_icons($social_icons, $output_type = true)
	{
		if ($social_icons) {
			foreach ($social_icons as $social_icon) {
				$acf_fc_layout = $social_icon['acf_fc_layout'];
				$svg_code = self::get_social_svg($acf_fc_layout);
				$svg_hover_code = self::get_hover_social_svg($acf_fc_layout);
				$svg_link = self::get_social_link($acf_fc_layout);
				$svg_hover_link = self::get_hover_social_link($acf_fc_layout);
				$social_link = $social_icon['social_link'];

				// Create a title and aria-label based on the social icon layout or link.
				$title = 'Visit our ' . ucfirst($acf_fc_layout) . ' page';
				$aria_label = 'Link to our ' . ucfirst($acf_fc_layout) . ' page';

				if ($social_link) {
					echo '<a href="' . esc_url($social_link) . '" target="_blank" class="' . esc_html($acf_fc_layout) . ' flex-center" title="' . esc_attr($title) . '" aria-label="' . esc_attr($aria_label) . '">';
					if ($output_type) {

						echo html_entity_decode($svg_code);
					} else {
						echo '<img height="20" width="20" src="' . esc_url($svg_link) . '" title="' . esc_attr($title) . '" alt="' . esc_attr($title) . '">';
						echo '<img class="hover-social-icon" height="20" width="20" src="' . esc_url($svg_hover_link) . '" title="' . esc_attr($title) . '" alt="' . esc_attr($title) . '">';
					}
					echo '</a>';
				}
			}
		}
	}

	/**
	 * Output Social icon SVG.
	 *
	 * @param string $key Social icon key.
	 * @return string SVG content or empty string if not found.
	 */
	public static function get_social_svg($key)
	{
		$file_path = get_template_directory() . '/assets/build/images/social-icons/' . $key . '.svg';

		if (file_exists($file_path)) {
			return file_get_contents($file_path);
		}

		return '';
	}

	/**
	 * Output hover Social icon SVG.
	 *
	 * @param string $key Social icon key.
	 * @return string SVG content or empty string if not found.
	 */
	public static function get_hover_social_svg($key)
	{
		$file_path = get_template_directory() . '/assets/build/images/social-icons/' . $key . '-hover.svg';

		if (file_exists($file_path)) {
			return file_get_contents($file_path);
		}

		return '';
	}

	/**
	 * Output Social icon link.
	 *
	 * @param string $key Social icon key.
	 * @return string URL of the social icon or empty string if the file doesn't exist.
	 */
	public static function get_social_link($key)
	{
		$file_path = get_template_directory() . '/assets/build/images/social-icons/' . $key . '.svg';

		if (file_exists($file_path)) {
			return get_template_directory_uri() . '/assets/build/images/social-icons/' . $key . '.svg';
		}

		return '';
	}

	/**
	 * Output hover Social icon link.
	 *
	 * @param string $key Social icon key.
	 * @return string URL of the hover social icon or empty string if the file doesn't exist.
	 */
	public static function get_hover_social_link($key)
	{
		$file_path = get_template_directory() . '/assets/build/images/social-icons/' . $key . '-hover.svg';

		if (file_exists($file_path)) {
			return get_template_directory_uri() . '/assets/build/images/social-icons/' . $key . '-hover.svg';
		}

		return '';
	}

	/**
	 * Output Social Share Icons (from ACF Options).
	 *
	 * @return void
	 */
	public static function the_social_share_icons()
	{
		$share_title = get_field('bst_var_share_title', 'option') ?? null;
		$social_share = get_field('bst_var_social_share', 'option') ?? null;

		if (empty($social_share) && empty($share_title)) {
			return;
		}

		$url   = urlencode(get_permalink());
		$title = urlencode(get_the_title());

		$social_info = [
			'facebook'  => [
				'url'  => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
				'icon' => 'facebook-share.svg',
			],
			'x'         => [
				'url'  => 'https://x.com/intent/tweet?url=' . $url . '&text=' . $title,
				'icon' => 'twitter-share.svg',
			],
			'linkedin'  => [
				'url'  => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $url . '&title=' . $title,
				'icon' => 'linkedin-share.svg',
			],
			'pinterest' => [
				'url'  => 'https://pinterest.com/pin/create/button/?url=' . $url . '&description=' . $title,
				'icon' => 'pinterest-share.svg',
			],
			'email'     => [
				'url'  => 'mailto:?subject=' . $title . '&body=' . $title . '%20' . $url,
				'icon' => 'email-share.svg',
			],
			'link'      => [
				'url'  => get_permalink(),
				'icon' => 'link-copy.svg',
				'copy' => true,
			],
		];
		?>
		<div class="social-icons">
			<?php if (!empty($share_title)) : ?>
				<div class="social-title paragraph-p3-semibold">
					<?php echo esc_html($share_title); ?>
				</div>
			<?php endif; ?>

			<ul>
				<?php foreach ($social_share as $network) :
					if (!isset($social_info[$network])) {
						continue;
					}

					$info      = $social_info[$network];
					$link      = $info['url'];
					$icon_file = get_template_directory_uri() . '/assets/src/images/social-shares/' . $info['icon'];
					$network_name = ucfirst($network);
					?>
					<li class="<?php echo esc_attr($network); ?>">
						<?php if (!empty($info['copy'])) : ?>
							<a href="javascript:void(0);" 
							data-url="<?php echo esc_url($link); ?>" 
							class="copy-link" 
							rel="noopener" 
							aria-label="<?php echo esc_attr("Copy $network_name link"); ?>">
						<?php else : ?>
							<a href="<?php echo esc_url($link); ?>" 
							target="_blank" 
							rel="noopener" 
							aria-label="<?php echo esc_attr("Share on $network_name"); ?>">
						<?php endif; ?>
							<img src="<?php echo esc_url($icon_file); ?>" alt="<?php echo esc_attr($network_name); ?>" />
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}

	/**
	 * Output Mobile Table of Contents HTML Wrapper.
	 *
	 * @return void
	 */
	public static function the_table_of_contents_mobile()
	{ 
		?>

		<!-- Mobile Table of Contents start -->
		<div class="tab-dropdown blog-detail-table-of-content">
			<button class="dropdown-toggle"
				id="blog-view"
				aria-expanded="false"
				aria-haspopup="true"
				aria-controls="blog-view">
				<?php echo esc_html__('Table of Contents', 'base-theme'); ?>
			</button>

			<ul id="blog-view"
				class="dropdown-menu"
				role="menu"
				aria-labelledby="blog-view">
				<!-- Will be populated by JavaScript -->
			</ul>
		</div>
		<!-- Mobile Table of Contents end -->

		<?php
	}

	/**
	 * Output Desktop Table of Contents HTML Wrapper.
	 *
	 * @return void
	 */
	public static function the_table_of_contents_desktop()
	{
		?>

		<!-- Desktop Table of Contents start -->
		<div class="tab-content-view">
			<div class="gl-s64"></div>

			<div class="ui-18-bold block-title blog-detail-table-of-content">
				<?php echo esc_html__('Table of Contents', 'base-theme'); ?>
			</div>

			<div class="gl-s16"></div>

			<div class="table-links">
				<ul class="sidebar-menu"><!-- JS will inject list items here --></ul>
			</div>

			<div class="gl-s36"></div>
		</div>
		<!-- Desktop Table of Contents end -->

		<?php
	}


	/**
	 * Check if the taxonomy terms exist.
	 *
	 * @param mixed $taxonomy        Contains the taxonomy name.
	 * @param bool  $hide_empty      Flag to hide empty terms.
	 *
	 * @return bool                  Returns true if terms exist, false otherwise.
	 */
	public static function is_taxonomy_terms_exist($taxonomy, $hide_empty = false)
	{
		$taxonomies = get_taxonomies();
		$taxonomy_exist = false;

		foreach ($taxonomies as $reg_taxonomy) {
			if ($reg_taxonomy === $taxonomy) {
				$taxonomy_exist = true;
				break;
			}
		}

		if ($taxonomy_exist) {
			$terms = get_terms(
				array(
					'taxonomy' => $taxonomy,
					'hide_empty' => $hide_empty,
				)
			);

			return !empty($terms); // Return true if terms exist, false otherwise.
		} else {
			return false; // Taxonomy doesn't exist.
		}
	}

	/**
	 * Getting the Post Read Time
	 *
	 * @param mixed $post_id post id.
	 *
	 * @return void
	 */
	public static function get_post_read_time($post_id)
	{
		// Get the post content.
		$post_content = get_post_field('post_content', $post_id);

		// Remove HTML tags and decode HTML entities.
		$stripped_content = wp_strip_all_tags(html_entity_decode($post_content));

		// Calculate the number of words in the post.
		$word_count = str_word_count($stripped_content);

		// Set an average reading speed (words per minute).
		$average_reading_speed = 200; // You can adjust this value.

		// Calculate the estimated reading time in minutes.
		$read_time = ceil($word_count / $average_reading_speed);

		return esc_html($read_time);
	}
	/**
	 * Page by Template.
	 *
	 * @param string $template_name template name.
	 *
	 * @return id
	 */
	public static function page_by_template($template_name)
	{

		$template_name = 'templates/template-' . $template_name . '.php';

		// Get all pages.
		$pages = get_pages();

		// Loop through each page.
		foreach ($pages as $page) {
			// Get the template file name for the page.
			$template_slug = get_page_template_slug($page->ID);

			// Check if the page is assigned to the specified template.
			if ($template_slug === $template_name) {
				return $page->ID;
			}
		}
	}
	/**
	 * Check if template is /blog.
	 */
	public static function is_blog()
	{
		// Get the current URL.
		$current_url = (isset($_SERVER['REQUEST_URI'])) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : null;
		if ($current_url) {

			// Define the pattern for "/blog/page/" followed by any number.
			$pattern = '/\/blog\/page\/\d+/';

			// Check if the pattern is present in the URL.
			if (preg_match($pattern, $current_url)) {
				return true;
			}
			return false;
		}
		return false;
	}
	/**
	 * Enqueue Script.
	 *
	 * @param string      $path Path of the file.
	 * @param array       $dependencies File dependencies.
	 * @param string|null $local_vars Local variable name.
	 * @param array       $data Local variable data.
	 * @param array       $args Additional arguments for the script.
	 */
	public static function enqueue_script($path, $dependencies = array('jquery'), $local_vars = null, $data = array(), $args = array())
	{
		$file_path = get_template_directory() . '/' . $path;
		$version = file_exists($file_path) ? filemtime($file_path) : false; // Check if file exists for versioning
		$name = explode('.', basename($path))[0] ?? basename($path);
		$name = 'wp-theme-' . $name;

		wp_register_script($name, get_template_directory_uri() . '/' . $path, $dependencies, $version, $args);

		if ($local_vars) {
			wp_localize_script($name, $local_vars, $data);
		}

		wp_enqueue_script($name);
		return $name;
	}

	/**
	 * Enqueue Scripts.
	 *
	 * @param array $paths paths of the file.
	 */
	public static function enqueue_scripts($paths)
	{
		$dependencies = array('jquery');
		foreach ($paths as $path) {
			$dependencies[] = self::enqueue_script($path, $dependencies);
		}
		return $dependencies;
	}

	/**
	 * Enqueue Script.
	 *
	 * @param string      $path         Path of the file.
	 * @param array       $dependencies File dependencies.
	 * @param string|null $local_vars   Local variable name for localization.
	 * @param array       $data         Data for localization.
	 * @param array       $args         Additional arguments for script registration.
	 *
	 * @return string The registered script handle.
	 */
	public static function register_script($path, $dependencies = array('jquery'), $local_vars = null, $data = array(), $args = array())
	{
		$file_path = get_theme_file_path($path);
		$version = file_exists($file_path) ? filemtime($file_path) : '1.0.0';
		$name = 'wp-theme-' . (explode('.', basename($path))[0] ?? basename($path));

		wp_register_script($name, get_template_directory_uri() . '/' . $path, $dependencies, $version, $args);

		if ($local_vars) {
			wp_localize_script($name, $local_vars, $data);
		}

		return $name;
	}


	/**
	 * Register Scripts.
	 *
	 * @param array $paths paths of the file.
	 */
	public static function register_scripts($paths)
	{
		$dependencies = array('jquery');
		foreach ($paths as $path) {
			$dependencies[] = self::register_script($path, $dependencies);
		}
		return $dependencies;
	}
	/**
	 * Enqueue Style.
	 *
	 * @param string $path path of the file.
	 */
	public static function enqueue_style($path)
	{
		$file_path = get_template_directory() . '/' . $path;
		if (file_exists($file_path)) {
			$version = filemtime($file_path);
		} else {
			// Default version or fallback to prevent errors
			$version = false;
		}

		$name = explode('.', basename($path))[0] ?? basename($path);
		wp_enqueue_style('wp-theme-' . $name, get_template_directory_uri() . '/' . $path, false, $version);
	}
	



}

class_alias('BaseTheme\Custom\WP_Theme_Custom', 'BaseTheme');

