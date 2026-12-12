<?php
/**
 * Class um_ext\um_mailchimp\Builtin
 * The Form Builder functionality.
 *
 * @package um_ext\um_math_captcha
 */

namespace um_ext\um_math_captcha;

defined( 'ABSPATH' ) || exit;

/**
 * Class um_ext\um_mailchimp\Builtin
 *
 * Call it this way: UM()->Math_Captcha()->builtin()
 *
 * @package um_ext\um_math_captcha
 */
class Builtin {

	/**
	 * Class constructor
	 */
	public function __construct() {
		add_filter( 'um_predefined_fields_hook', array( $this, 'predefined_fields' ) );
	}

	/**
	 * Add the "Math Captcha" field.
	 *
	 * @since 1.2.0
	 *
	 * @param array $predefined_fields UM fields.
	 * @return array
	 */
	public function predefined_fields( $predefined_fields ) {

		$predefined_fields['um_math_challenge'] = array(
			'metakey'     => 'um_math_challenge',
			'type'        => 'text',
			'title'       => __( 'Math Captcha', 'um-math-captcha' ),
			'label'       => __( 'Solve this simple Math: ', 'um-math-captcha' ),
			'placeholder' => __( 'Your answer...', 'um-math-captcha' ),
			'visibility'  => 'edit',
			'required'    => true,
			'editable'    => true,
		);

		return $predefined_fields;
	}
}
