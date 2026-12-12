<?php
/**
 * Class um_ext\um_mailchimp\Form
 * Frontend form functionality.
 *
 * @package um_ext\um_math_captcha
 */

namespace um_ext\um_math_captcha;

defined( 'ABSPATH' ) || exit;

/**
 * Class for the Form and Fields functionality.
 *
 * Call it this way: UM()->Math_Captcha()->form()
 *
 * @package um_ext\um_math_captcha
 */
class Form {

	/**
	 * Class constructor
	 */
	public function __construct() {
		add_action( 'um_after_register_fields', array( $this, 'display' ), 10, 2 );
		add_action( 'um_submit_form_errors_hook', array( $this, 'validate' ), 20, 2 );
		add_filter( 'um_edit_label_um_math_challenge', array( $this, 'edit_label' ), 10, 2 );
		add_filter( 'um_edit_um_math_challenge_field_value', array( $this, 'edit_value' ), 10, 2 );
	}

	/**
	 * Display the "Math Captcha" field in the registration form.
	 *
	 * @since 1.2.0
	 *
	 * @param array $form_data Form settings.
	 * @param int   $form_id   Form ID.
	 */
	public function display( $form_data, $form_id ) {
		if ( $this->has_captcha_field( $form_id, $form_data ) ) {
			return;
		}

		$field_data = UM()->fields()->get_field( 'um_math_challenge' );
		if ( ! empty( $form_data['math_captcha_label'] ) ) {
			$field_data['label'] = $form_data['math_captcha_label'];
		}
		if ( ! empty( $form_data['math_captcha_placeholder'] ) ) {
			$field_data['placeholder'] = $form_data['math_captcha_placeholder'];
		}
		if ( ! empty( $form_data['math_captcha_help'] ) ) {
			$field_data['help'] = $form_data['math_captcha_help'];
		}

		$content = UM()->fields()->edit_field( 'um_math_challenge', $field_data );

		echo wp_kses( $content, UM()->get_allowed_html( 'templates' ) );
	}

	/**
	 * Add a Math to the field label.
	 *
	 * @since 1.2.0
	 *
	 * @param string $label Field label.
	 * @param array  $data  Field data.
	 * @return string Modified field label.
	 */
	public function edit_label( $label, $data ) {

		if ( 'um_math_challenge' === $data['metakey'] ) {
			UM()->Math_Captcha()->lib()->reset_captcha();
			$label .= ' ' . UM()->Math_Captcha()->lib()->get_captcha_text() . ' = ?';
		}

		return $label;
	}

	/**
	 * Clear the previous Math solution.
	 *
	 * @param string $value Field value.
	 * @param string $key   Field key.
	 * @return string Cleared field value.
	 */
	public function edit_value( $value, $key ) {

		if ( 'um_math_challenge' === $key ) {
			$value = '';
		}

		return $value;
	}

	/**
	 * Check whether the form contains a "Math Captcha" field.
	 *
	 * @since 1.2.0
	 *
	 * @param int   $form_id   Form ID.
	 * @param array $form_data Form settings.
	 * @return bool
	 */
	public function has_captcha_field( $form_id = 0, $form_data = array() ) {

		if ( ! empty( $form_data['custom_fields'] ) ) {
			$fields = maybe_unserialize( $form_data['custom_fields'] );
		} elseif ( $form_id > 0 ) {
			$fields = UM()->query()->get_attr( 'custom_fields', $form_id );
		} else {
			$fields = UM()->form()->form_data['custom_fields'];
		}

		return ! empty( $fields ) && array_key_exists( 'um_math_challenge', $fields );
	}

	/**
	 * Validate the "Math Captcha" field when the registration form has been submitted.
	 *
	 * @since 1.2.0
	 *
	 * @param array $post_form Submission array.
	 * @param array $form_data Form settings.
	 */
	public function validate( $post_form, $form_data ) {
		if ( empty( $form_data['form_id'] ) ) {
			return;
		}

		if ( ( 'register' === $form_data['mode'] && empty( $form_data['math_captcha'] ) )
				|| $this->has_captcha_field( $form_data['form_id'] ) ) {

			if ( empty( $post_form['um_math_challenge'] ) ) {
				UM()->form()->add_error(
					'um_math_challenge',
					__( 'Math Captcha is required.', 'um-math-captcha' )
				);
			} elseif ( ! UM()->Math_Captcha()->lib()->validate( $post_form['um_math_challenge'] ) ) {
				UM()->form()->add_error(
					'um_math_challenge',
					__( 'Incorrect answer. Please try again.', 'um-math-captcha' )
				);
			}
		}
	}
}
