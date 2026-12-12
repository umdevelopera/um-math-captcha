<?php
/**
 * Class um_ext\um_math_captcha\admin\Plugin
 * Extend plugin description.
 *
 * @package um_ext\um_math_captcha\admin
 */

namespace um_ext\um_math_captcha\admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class um_ext\um_math_captcha\admin\Metabox
 *
 * Call it this way: UM()->Math_Captcha()->admin()->plugin()
 *
 * @package um_ext\um_math_captcha\admin
 */
class Plugin {

	/**
	 * Class constructor
	 */
	public function __construct() {
		add_action( 'after_plugin_row_meta', array( $this, 'print_description' ), 10, 2 );
	}

	/**
	 * Extend plugin description.
	 *
	 * @param string $plugin_file Refer to {@see 'plugin_row_meta'} filter.
	 * @param array  $plugin_data Refer to {@see 'plugin_row_meta'} filter.
	 */
	public function print_description( $plugin_file, $plugin_data ) {
		if ( 'ultimate-member/ultimate-member.php' === $plugin_file && 'ultimate-member' === $plugin_data['slug'] ) {
			if ( ! defined( 'UM_PLUGIN_DESCRIPTION' ) ) {
				$text  = __( 'Find free and paid extensions for Ultimate Members on', 'um-math-captcha' );
				$text .= ' <a href="https://ultimatemember.com/extensions/" target="_blank">ultimatemember.com</a>,';
				$text .= ' <a href="https://wordpress.org/plugins/tags/ultimate-member/" target="_blank">wordpress.org</a>,';
				$text .= ' <a href="https://github.com/topics/ultimate-member" target="_blank">github.com</a>.';

				echo wp_kses_post( $text );
				define( 'UM_PLUGIN_DESCRIPTION', true );
			}
		}
	}
}
