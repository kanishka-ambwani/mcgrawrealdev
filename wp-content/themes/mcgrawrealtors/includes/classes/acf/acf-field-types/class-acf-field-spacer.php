<?php
/**
 * Functions for advanced custom fields plugin
 *
 * @link https://www.advancedcustomfields.com/resources/
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

namespace BaseTheme\Acf\Acf_Fields;

/**
 * Template Class For Acf Block Field Headings
 *
 * Template Class
 *
 * @category Acf_Field
 * @package  McGraw Realtors
 */
class Acf_Field_Spacer extends \acf_field {
	/**
	 * Controls field type visibility in REST requests.
	 *
	 * @var bool
	 */
	public $show_in_rest = true;

	/**
	 * Environment values relating to the theme or plugin.
	 *
	 * @var array $env Plugin or theme context such as 'url' and 'version'.
	 */
	private $env;

	/**
     * Cloning property (PHP 8.2 safe).
     *
     * @var array
     */
    private array $cloning = [];

	/**
	 * Constructor.
	 */
	public function __construct() {
		/**
		 * Field type reference used in PHP and JS code.
		 *
		 * No spaces. Underscores allowed.
		 */
		$this->name = 'spacer';

		/**
		 * Field type label.
		 *
		 * For public-facing UI. May contain spaces.
		 */
		$this->label = __( 'Spacer', 'mcgraw_realtors' );

		/**
		 * The category the field appears within in the field type picker.
		 */
		$this->category = 'basic'; // basic | content | choice | relational | jquery | layout | CUSTOM GROUP NAME.

		/**
		 * Defaults for your custom user-facing settings for this field type.
		 */
		$this->defaults = array( 'default_value' => '' );

		/**
		 * Strings used in JavaScript code.
		 *
		 * Allows JS strings to be translated in PHP and loaded in JS via:
		 *
		 * ```js
		 * const errorMessage = acf._e("spacer", "error");
		 * ```
		 */
		$this->l10n = array( 'error' => __( 'Error! Please enter a higher value', 'mcgraw_realtors' ) );

		$this->env = array(
			'url'     => site_url( str_replace( ABSPATH, '', __DIR__ ) ), // URL to the acf-FIELD-NAME directory.
			'version' => '1.0', // Replace this with your theme or plugin version constant.
		);

		parent::__construct();
	}

	/**
	 * Render Acf Field
	 *
	 *  @param array $field is a array of theme categories.
	 *
	 *  @return void
	 */
	public function render_field_settings( $field ) {
		/*
		 * Repeat for each setting you wish to display for this field type.
		 */
		acf_render_field_setting(
			$field,
			array(
				'label'        => __( 'Default Value', 'mcgraw_realtors' ),
				'instructions' => __( 'Customize the input default Value', 'mcgraw_realtors' ),
				'type'         => 'text',
				'name'         => 'default_value',
				'append'       => '',
			)
		);

		// To render field settings on other tabs in ACF 6.0+:
		// https://www.advancedcustomfields.com/resources/adding-custom-settings-fields/#moving-field-setting.
	}

	/**
	 * HTML content to show when a publisher edits the field on the edit screen.
	 *
	 * @param array $field The field settings and values.
	 * @return void
	 */
	public function render_field( $field ) {
		// Debug output to show what field data is available.
		$option_html = '';

	$options = array(
		'0'   => 'No Spacer (0px)',
		'2'   => 'Spacer (2px)',
		'4'   => 'Spacer (4px)',
		'6'   => 'Spacer (6px)',
		'8'   => 'Spacer (8px)',
		'12'  => 'Spacer (12px)',
		'16'  => 'Spacer (16px)',
		'20'  => 'Spacer (20px)',
		'24'  => 'Spacer (24px)',
		'30'  => 'Spacer (30px)',
		'36'  => 'Spacer (36px)',
		'44'  => 'Spacer (44px)',
		'52'  => 'Spacer (52px)',
		'64'  => 'Spacer (64px)',
		'80'  => 'Spacer (80px)',
		'89'  => 'Spacer (89px)',
		'90'  => 'Spacer (90px)',
		'96'  => 'Spacer (96px)',
		'108' => 'Spacer (108px)',
		'115' => 'Spacer (115px)',
		'120' => 'Spacer (120px)',
		'128' => 'Spacer (128px)',
		'156' => 'Spacer (156px)',
		'200' => 'Spacer (200px)',
		'256' => 'Spacer (256px)',
	);
 
		if ( $options ) {
			foreach ( $options as $key => $option ) {
				if ( esc_attr( $field['value'] ) == $key ) {
					$selected = 'selected';
				} else {
					$selected = '';
				}
				$option_html .= '<option ' . $selected . ' value="' . $key . '">' . $option . '</option>';
			}
			?>
		<select name="<?php echo esc_attr( $field['name'] ); ?>">
			<?php echo html_entity_decode( $option_html ); ?>
		</select>
			<?php
		} else {
			echo 'please set default spacer values';
		}
	}


}
