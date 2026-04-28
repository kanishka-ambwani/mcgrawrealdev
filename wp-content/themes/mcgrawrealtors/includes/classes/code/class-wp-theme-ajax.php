<?php
/**
 * Ajax related functions
 *
 * @link https://codex.wordpress.org/AJAX#Ajax_in_WordPress
 *
 * @package McGraw Realtors
 * @since 1.0.0
 */

namespace BaseTheme\Ajax;

class WP_Theme_Ajax {

	public function __construct() {
		add_action( 'wp_ajax_nopriv_ajax_filter', array( $this, 'ajax_filter' ) );
		add_action( 'wp_ajax_ajax_filter', array( $this, 'ajax_filter' ) );
	}

	public function ajax_filter() {

		check_ajax_referer( 'ajax_nonce', 'nonce' );

		$category = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : '';
		$paged    = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;

		$args = array(
			'post_type'      => 'post',
			'posts_per_page' => get_option( 'posts_per_page' ),
			'paged'          => $paged,
		);

		if ( ! empty( $category ) ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'category',
					'field'    => 'slug',
					'terms'    => $category,
				),
			);
		}

		$query = new \WP_Query( $args );

		ob_start();

		if ( $query->have_posts() ) :
			while ( $query->have_posts() ) : $query->the_post();
				get_template_part( 'partials/content', 'archive-post' );
			endwhile;
		else :
			get_template_part( 'partials/content', 'none' );
		endif;

		wp_reset_postdata();
		$html = ob_get_clean();

		$pagination = '';
		if ( class_exists( 'BaseTheme' ) && $query->max_num_pages > 1 ) {
			ob_start();
			\BaseTheme::ajax_pagination( $query->max_num_pages, $paged, 2 );
			$pagination = ob_get_clean();
		}

		wp_send_json_success(
			array(
				'html'       => $html,
				'pagination' => $pagination,
			)
		);
	}
}
new WP_Theme_Ajax();
