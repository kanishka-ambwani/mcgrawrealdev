<?php

namespace BaseTheme\Acf\Acf_Fields;

if (!class_exists('acf_field')) {
    return;
}

class Acf_Field_Menu_Select extends \acf_field {

    public function __construct() {

        $this->name     = 'nav_menu';
        $this->label    = esc_html__('Nav Menu', 'mcgraw_realtors');
        $this->category = 'GLIDE Design';

        $this->defaults = [
            'save_format' => 'menu',
            'allow_null'  => 0,
            'container'   => 'div',
        ];

        parent::__construct();
    }

    /**
     * Field settings (ACF sidebar)
     */
    public function render_field_settings($field) {

        acf_render_field_setting($field, [
            'label'        => esc_html__('Return Value', 'mcgraw_realtors'),
            'instructions' => esc_html__('Specify the returned value on front end', 'mcgraw_realtors'),
            'type'         => 'radio',
            'name'         => 'save_format',
            'layout'       => 'horizontal',
            'choices'      => [
                'menu'   => esc_html__('Nav Menu HTML', 'mcgraw_realtors'),
                'object' => esc_html__('Nav Menu Object', 'mcgraw_realtors'),
                'id'     => esc_html__('Nav Menu ID', 'mcgraw_realtors'),
            ],
        ]);

        acf_render_field_setting($field, [
            'label'        => esc_html__('Menu Container', 'mcgraw_realtors'),
            'instructions' => esc_html__("What to wrap the menu with (HTML return only)", 'mcgraw_realtors'),
            'type'         => 'select',
            'name'         => 'container',
            'choices'      => $this->get_allowed_nav_container_tags(),
        ]);

        acf_render_field_setting($field, [
            'label'   => esc_html__('Allow Null?', 'mcgraw_realtors'),
            'type'    => 'radio',
            'name'    => 'allow_null',
            'layout'  => 'horizontal',
            'choices' => [
                1 => esc_html__('Yes', 'mcgraw_realtors'),
                0 => esc_html__('No', 'mcgraw_realtors'),
            ],
        ]);
    }

    /**
     * Render field input
     */
    public function render_field($field) {

        $menus = $this->get_nav_menus((bool) $field['allow_null']);

        if (empty($menus)) {
            return;
        }
        ?>
        <div class="custom-acf-nav-menu">
            <select
                id="<?php echo esc_attr($field['id']); ?>"
                class="<?php echo esc_attr($field['class']); ?>"
                name="<?php echo esc_attr($field['name']); ?>"
            >
                <?php foreach ($menus as $menu_id => $menu_name) : ?>
                    <option value="<?php echo esc_attr($menu_id); ?>" <?php selected($field['value'], $menu_id); ?>>
                        <?php echo esc_html($menu_name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
    }

    /**
     * Get allowed container tags
     */
    protected function get_allowed_nav_container_tags() {

        $tags = apply_filters('wp_nav_menu_container_allowedtags', ['div', 'nav']);

        $choices = [
            '0' => esc_html__('None', 'mcgraw_realtors'),
        ];

        foreach ($tags as $tag) {
            $choices[$tag] = ucfirst($tag);
        }

        return $choices;
    }

    /**
     * Get nav menus list
     */
    protected function get_nav_menus($allow_null = false) {

        $menus = wp_get_nav_menus();
        $items = [];

        if ($allow_null) {
            $items[''] = esc_html__('- Select -', 'mcgraw_realtors');
        }

        foreach ($menus as $menu) {
            $items[$menu->term_id] = $menu->name;
        }

        return $items;
    }

    /**
     * Format value for frontend
     */
    public function format_value($value, $post_id, $field) {

        if (empty($value)) {
            return false;
        }

        switch ($field['save_format']) {

            case 'object':
                return wp_get_nav_menu_object($value) ?: false;

            case 'menu':
                ob_start();
                wp_nav_menu([
                    'menu'            => (int) $value,
                    'container'       => $field['container'] ?: false,
                    'container_class' => 'mcgraw_realtors',
                    'fallback_cb'     => false,
                ]);
                return ob_get_clean();

            default:
                return (int) $value;
        }
    }

    public function load_value($value, $post_id, $field) {
        return $value;
    }
}
