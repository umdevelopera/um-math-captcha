<?php
/**
 * Class um_ext\um_math_captcha\admin\Site_Health
 * Site Health info.
 *
 * @package um_ext\um_math_captcha\admin
 */

namespace um_ext\um_math_captcha\admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class um_ext\um_math_captcha\admin\Site_Health
 *
 * Call it this way: UM()->Math_Captcha()->admin()->site_health()
 *
 * @package um_ext\um_math_captcha\admin
 */
class Site_Health {

	/**
	 * Class constructor
	 */
	public function __construct() {
		add_filter( 'um_debug_information_register_form', array( $this, 'register_form_metabox' ), 20, 2 );
	}

	/**
	 * Add info about settings in the "Math Captcha" metabox.
	 *
	 * @param array $info    Prepared info about the registration form.
	 * @param int   $form_id Form ID.
	 * @return array Extended info about the registration form.
	 */
	public function register_form_metabox( $info, $form_id ) {
		$labels = array(
			0 => esc_attr__( 'Yes', 'um-math-captcha' ),
			1 => esc_attr__( 'No', 'um-math-captcha' ),
		);

		$data = array();

		$data[ __( 'Display on this form', 'um-math-captcha' ) ] = $labels[ (int) get_post_meta( $form_id, '_um_register_math_captcha', true ) ];
		$data[ __( 'Label', 'um-math-captcha' ) ]                = (string) get_post_meta( $form_id, '_um_register_math_captcha_label', true );
		$data[ __( 'Placeholder', 'um-math-captcha' ) ]          = (string) get_post_meta( $form_id, '_um_register_math_captcha_placeholder', true );
		$data[ __( 'Help Text', 'um-math-captcha' ) ]            = (string) get_post_meta( $form_id, '_um_register_math_captcha_help', true );

		$info[] = array(
			'math_captcha' => array(
				'label' => __( 'Math Captcha', 'um-math-captcha' ),
				'value' => $data,
			),
		);

		return $info;
	}
}
