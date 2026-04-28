<?php
/**
 * Custom walker settings.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

namespace BaseTheme\Walker\Settings;

use \Walker_Nav_Menu_Checklist;
/**
 * Template Class For Walker ACF setting
 *
 * Template Class
 *
 * @category Walker_Class
 * @package  McGraw Realtors
 */
class WP_Theme_Walker_Settings {
	/**
	 * Define class Constructor
	 **/
	public function __construct() {

		add_action( 'admin_head-nav-menus.php', array( $this, 'register_menu_metabox' ) );
		add_action( 'acf/init', array( $this, 'acf_init_location_types' ) );

		add_filter( 'wp_setup_nav_menu_item', array( $this, 'mitypes_setup_nav_menu_items' ) );

		//Custom walker to add mega menu class to menu item.
		add_filter( 'walker_nav_menu_start_el', array( $this, 'add_mega_menu_item_callback' ), 10, 4 );

		// Add custom classes to menu items if Mega Menu is enabled
		add_filter( 'nav_menu_css_class', array( $this, 'add_mega_menu_item_class_callback' ), 10, 4 );


	}

	/**
	 * Add Mega Menu HTML structure to menu items.
	 *
	 * @param string $item_output Original menu item HTML.
	 * @param object $item        Menu item object.
	 * @param int    $depth       Menu depth level.
	 * @param object $args        Menu arguments.
	 *
	 * @return string Modified menu item output.
	 */
	public function add_mega_menu_item_callback( $item_output, $item, $depth, $args ) {

		// ACF field: enable/disable Mega Menu.
		$mega_menu_enable = get_field( 'bst_var_mmo_mega_menu_enable', $item->ID );

		// Process only top-level items.
		if ( 0 === $depth ) {

			if ( 'yes' === $mega_menu_enable ) {

				// ACF fields for submenu selection.
				$sub_menus = get_field( 'bst_var_select_sub_menu', $item->ID );

				ob_start(); ?>
				<span class="menu-expand" role="none"></span>
				<div class="mega-dropdown stories-mega-dropdown container-1260" id="mega-dropdown-<?php echo esc_attr( $item->ID ); ?>">
					<div class="mega-dropdown-card wrapper">
						<div class="col-left">
							<?php
							if ( $sub_menus ) {
								// Render submenu output using the class method.
								echo $this->render_mega_menu_output( $sub_menus ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						</div>
					</div>
				</div>
				<?php
				$mega_menu_html = ob_get_clean();

				// Wrap the main item and append Mega Menu dropdown.
				$item_output = '<div class="list-angle" aria-haspopup="true" aria-expanded="false"><div class="triangle-touch">' . $item_output . '</div></div>' . $mega_menu_html;

			} else {

				// If menu item has children, add expand icon.
				if ( ! empty( $item->classes ) && in_array( 'menu-item-has-children', $item->classes, true ) ) {
					$item_output = '<div class="list-angle">' . $item_output . '</div><span class="menu-expand" role="none"></span>';
				} else {
					$item_output = '<div class="list-angle">' . $item_output . '</div>';
				}
			}
		} else {
			// For child menu items, return the default output.
			return $item_output;
		}

		return $item_output;
	}

	/**
	 * Render custom output for Teesnap Sub Menu (ACF: bst_var_select_sub_menu).
	 *
	 * Accepts:
	 *  - string menu slug / menu id
	 *  - array of slugs/ids
	 *
	 * Each menu item may use ACF fields:
	 *  - bst_var_mega_menu_icon (attachment ID)
	 *  - bst_var_mega_menu_description (string)
	 *
	 * @param string|int|array $menu_slug_or_id Menu slug, ID or array of slugs/IDs.
	 * @return string HTML output for the Mega Menu.
	 */
	public function render_mega_menu_output( $menu_slug_or_id ) : string {
		// Normalize to array for easier handling.
		if ( empty( $menu_slug_or_id ) ) {
			return '';
		}

		$menus = is_array( $menu_slug_or_id ) ? $menu_slug_or_id : array( $menu_slug_or_id );

		$output = '<div class="grid-icon-container">';

		foreach ( $menus as $menu ) {

			// Try to get items for this menu identifier.
			$menu_items = wp_get_nav_menu_items( $menu );

			// If no items found, continue to next.
			if ( ! $menu_items ) {
				continue;
			}

			foreach ( $menu_items as $item ) {

				// ACF fields attached to the menu item.
				$icon_id     = get_field( 'bst_var_mega_menu_icon', $item->ID );
				$description = get_field( 'bst_var_mega_menu_description', $item->ID );

				$icon = '';
				if ( $icon_id ) {
					// wp_get_attachment_image returns already escaped HTML for src but not attributes.
					$icon = wp_get_attachment_image(
						$icon_id,
						'admin-landscape',
						false,
						array(
							'class'  => 'site-logo',
							'width'  => 24,
							'height' => 24,
						)
					);
				}

				$title = isset( $item->title ) ? wp_kses_post( $item->title ) : '';
				$link  = isset( $item->url ) ? esc_url_raw( $item->url ) : '';
				$desc  = is_string( $description ) ? esc_html( $description ) : '';
				$target = ! empty( $item->target ) ? esc_attr( $item->target ) : '';

				$rel = ( '_blank' === $target ) ? ' rel="noopener noreferrer"' : '';

				// Build markup.
				$output .= '<div class="grid-icon-item">';
				$output .= '<a href="' . esc_url( $link ) . '" class="grid-icon-click"' . ( $target ? ' target="' . $target . '"' : '' ) . $rel. '>';

				if ( $icon ) {
					$output .= '<div class="icon-show">' . $icon . '</div>';
				}

				$output .= '<div class="grid-icon-content">';
				$output .= '<div class="gl-s16"></div>';
				$output .= '<div class="ui-label-m-bold-sg icon-title">' . $title . '</div>';
				$output .= '<div class="gl-s6"></div>';
				$output .= '<div class="ui-label-2xs-regular-int icon-content">' . $desc . '</div>';
				$output .= '</div>'; // .grid-icon-content

				$output .= '</a>';
				$output .= '</div>'; // .grid-icon-item
			}
		}

		$output .= '</div>'; // .grid-icon-container

		return $output;
	}

	/**
	 * Add custom CSS classes to menu items if Mega Menu is enabled.
	 *
	 * @param array  $classes Array of CSS classes.
	 * @param object $item    The current menu item.
	 * @param object $args    Menu arguments.
	 * @param int    $depth   Depth level.
	 *
	 * @return array Modified classes.
	 */
	public function add_mega_menu_item_class_callback( $classes, $item, $args, $depth ) {

		// ACF field: enable/disable Mega Menu.
		$mega_menu_enable = get_field( 'bst_var_mmo_mega_menu_enable', $item->ID );

		// If Mega Menu is enabled, append custom classes.
		if ( 'yes' === $mega_menu_enable ) {
			$classes[] = 'menu-item-has-children mega-menu-enabled';
		}

		return $classes;
	}

	/**
	 * Register menu meta box
	 *
	 * @return void
	 */
	public function register_menu_metabox() {
		$custom_param = array( 0 => 'This param will be passed to my_render_menu_metabox' );

		add_meta_box( 'mega-menu-metabox', 'Mega Menu', array( $this, 'render_menu_metabox' ), 'nav-menus', 'side', 'default', $custom_param );
	}
	/**
	 * Displays a menu metabox
	 *
	 * @param string $object Not used.
	 * @param array  $args Parameters and arguments. If you passed custom params to add_meta_box(),
	 *  they will be in $args['args'].
	 */
	public function render_menu_metabox( $object, $args ) {
		global $nav_menu_selected_id;

		// Create an array of objects that imitate Post objects.
		$my_items  = array(

			(object) array(
				'ID'               => 1,
				'db_id'            => 0,
				'menu_item_parent' => 0,
				'object_id'        => 1,
				'post_parent'      => 0,
				'type'             => 'mega-menu-1',
				'object'           => 'mega-menu-1',
				'type_label'       => 'Menu Item 1',
				'title'            => 'Menu Item 1',
				'url'              => '',
				'target'           => '',
				'attr_title'       => 'Mega',
				'description'      => 'Mega',
				'classes'          => array(),
				'xfn'              => '',
			),
			(object) array(
				'ID'               => 2,
				'db_id'            => 0,
				'menu_item_parent' => 0,
				'object_id'        => 1,
				'post_parent'      => 0,
				'type'             => 'mega-menu-2',
				'object'           => 'mega-menu-2',
				'type_label'       => 'Menu Item 2',
				'title'            => 'Menu Item 2',
				'url'              => '',
				'target'           => '',
				'attr_title'       => 'Mega',
				'description'      => 'Mega',
				'classes'          => array(),
				'xfn'              => '',
			),
		);
		$db_fields = false;
		// If your links will be hierarchical, adjust the $db_fields array bellow.

		$db_fields = array(
			'parent' => 'parent',
			'id'     => 'post_parent',
		);

		$walker = new \Walker_Nav_Menu_Checklist( $db_fields );

		$removed_args = array(
			'action',
			'customlink-tab',
			'edit-menu-item',
			'menu-item',
			'page-tab',
			'_wpnonce',
		); ?>
		<div id="my-plugin-div">
			<div id="tabs-panel-my-plugin-all" class="tabs-panel tabs-panel-active">
			<ul id="my-plugin-checklist-pop" class="categorychecklist form-no-clear" >
				<?php echo walk_nav_menu_tree( array_map( 'wp_setup_nav_menu_item', $my_items ), 0, (object) array( 'walker' => $walker ) ); ?>
			</ul>

			<p class="button-controls">
				<span class="add-to-menu">
					<input type="submit"<?php wp_nav_menu_disabled_check( $nav_menu_selected_id ); ?> class="button-secondary submit-add-to-menu right" value="<?php esc_attr_e( 'Add to Menu' ); ?>" name="add-my-plugin-menu-item" id="submit-my-plugin-div" />
					<span class="spinner"></span>
				</span>
			</p>
		</div>
		<?php
	}

	/**
	 * Change the meme type of the menu items.
	 *
	 * @param object $menu_item is a object of menu item.
	 *
	 * @return object
	 */
	public function mitypes_setup_nav_menu_items( $menu_item ) {
		if ( 'mega-menu-1' === $menu_item->type ) {
			update_post_meta( $menu_item->ID, '_custom_item_type', 'mega-menu-1' );
			$menu_item->type_label = 'Menu Item 1';
		}
		if ( 'mega-menu-2' === $menu_item->type ) {
			update_post_meta( $menu_item->ID, '_custom_item_type', 'mega-menu-2' );
			$menu_item->type_label = 'Menu Item 2';
		}
		return $menu_item;
	}
	/**
	 * Init WP_Theme_Walker_Acf_Settings Class.
	 *
	 * @return void
	 */
	public function acf_init_location_types() {

		// Check function exists, then include and register the custom location type class.
		if ( function_exists( 'acf_register_location_type' ) ) {
			acf_register_location_type( '\BaseTheme\Walker\Settings\ACF\WP_Theme_Walker_Acf_Settings' );
			if ( is_multisite() ) {
				acf_register_location_type( '\BaseTheme\Walker\Settings\ACF\WP_Theme_Acf_Multisite_Support' );
			}
		}
	}


}
new WP_Theme_Walker_Settings();
