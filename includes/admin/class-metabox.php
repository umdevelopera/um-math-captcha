<?php
/**
 * Class um_ext\um_math_captcha\admin\Metabox
 * Initialize metaboxes.
 *
 * @package um_ext\um_math_captcha\admin
 */

namespace um_ext\um_math_captcha\admin;

use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Class um_ext\um_math_captcha\admin\Metabox
 *
 * Call it this way: UM()->Math_Captcha()->admin()->metabox()
 *
 * @package um_ext\um_math_captcha\admin
 */
class Metabox {

	/**
	 * Class constructor
	 */
	public function __construct() {
		global $current_screen;
		if ( isset( $current_screen ) && 'um_form' === $current_screen->id ) {
			add_action( 'add_meta_boxes', array( &$this, 'add_metaboxes' ), 1 );
			add_filter( 'um_form_meta_map', array( &$this, 'form_meta_map' ) );
		}
	}

	/**
	 * Add metaboxes.
	 *
	 * @see \um\admin\core\Admin_Metabox::load_metabox_form()
	 * @global WP_Post $post The post object.
	 */
	public function add_metaboxes() {
		global $post;

		if ( ! UM()->Math_Captcha()->form()->has_captcha_field( $post->ID ) ) {
			// Display the "Math Captcha" metabox if there is no "Math Captcha" field in the form.
			add_meta_box(
				// pattern: "um-admin-form-TEMPLATE_NAME{PLUGIN_PATH}".
				'um-admin-form-register{' . UM_MATH_CAPTCHA_PATH . '}',
				__( 'Math Captcha', 'um-math-captcha' ),
				array( UM()->metabox(), 'load_metabox_form' ),
				'um_form',
				'side'
			);
		}
	}

	/**
	 * Merges additional form meta keys and their sanitize methods into the existing form meta map.
	 *
	 * @see \um\admin\Admin::init_variables() hook `um_form_meta_map`
	 *
	 * @param array $map The current form meta map.
	 *
	 * @return array The updated form meta map with additional keys and sanitize methods.
	 */
	public function form_meta_map( $map ) {

		$metabox_map = array(
			'_um_register_math_captcha'             => array(
				'sanitize' => 'bool',
			),
			'_um_register_math_captcha_label'       => array(
				'sanitize' => 'text',
			),
			'_um_register_math_captcha_placeholder' => array(
				'sanitize' => 'text',
			),
			'_um_register_math_captcha_help'        => array(
				'sanitize' => 'text',
			),
		);

		return array_merge( $map, $metabox_map );
	}
}
