<?php
/**
 * Init the extension.
 *
 * @package um_ext\um_math_captcha
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class UM_Math_Captcha
 *
 * Call it this way: UM()->Math_Captcha()
 *
 * @package um_ext\um_math_captcha
 */
class UM_Math_Captcha {

	/**
	 * An instance of the UM_Math_Captcha class.
	 *
	 * @var UM_Math_Captcha
	 */
	private static $instance;

	/**
	 * An instance of the MathCaptcha class.
	 *
	 * @var MathCaptcha
	 */
	private static $lib;

	/**
	 * Creates an instance of the class.
	 *
	 * @return UM_Math_Captcha
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * UM_Math_Captch constructor.
	 */
	public function __construct() {
		$this->builtin();

		if ( UM()->is_request( 'admin' ) && ! defined( 'DOING_AJAX' ) ) {
			$this->admin();
		} elseif ( UM()->is_request( 'frontend' ) ) {
			$this->form();
		}
	}

	/**
	 * Admin dashboard functionality.
	 *
	 * @return um_ext\um_math_captcha\admin\Init
	 */
	public function admin() {
		if ( empty( UM()->classes['um_ext\um_math_captcha\admin\Init'] ) ) {
			UM()->classes['um_ext\um_math_captcha\admin\Init'] = new um_ext\um_math_captcha\admin\Init();
		}
		return UM()->classes['um_ext\um_math_captcha\admin\Init'];
	}

	/**
	 * The Form Builder functionality.
	 *
	 * @return um_ext\um_math_captcha\Builtin
	 */
	public function builtin() {
		if ( empty( UM()->classes['um_ext\um_math_captcha\Builtin'] ) ) {
			UM()->classes['um_ext\um_math_captcha\Builtin'] = new um_ext\um_math_captcha\Builtin();
		}
		return UM()->classes['um_ext\um_math_captcha\Builtin'];
	}

	/**
	 * Frontend form functionality.
	 *
	 * @return um_ext\um_math_captcha\Form
	 */
	public function form() {
		if ( empty( UM()->classes['um_ext\um_math_captcha\Form'] ) ) {
			UM()->classes['um_ext\um_math_captcha\Form'] = new um_ext\um_math_captcha\Form();
		}
		return UM()->classes['um_ext\um_math_captcha\Form'];
	}

	/**
	 * Creates an instance of the MathCaptcha class.
	 *
	 * @return MathCaptcha
	 */
	public function lib() {
		if ( is_null( self::$lib ) ) {
			if ( ! class_exists( 'MathCaptcha' ) ) {
				require_once UM_MATH_CAPTCHA_PATH . 'vendor/autoload.php';
			}

			if ( ! session_id() ) {
				session_start();
			}

			self::$lib = new MathCaptcha();
		}
		return self::$lib;
	}
}
