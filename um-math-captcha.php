<?php
/**
 * Plugin Name: Ultimate Member - Math Captcha
 * Plugin URI:  https://github.com/umdevelopera/um-math-captcha
 * Description: Adds the Math Captcha field to the registration form.
 * Author:      umdevelopera
 * Author URI:  https://github.com/umdevelopera
 * License:     GPLv3
 * License URI: http://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: um-math-captcha
 * Domain Path: /languages
 *
 * Requires Plugins: ultimate-member
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * UM version: 2.14.0
 * Version: 1.2.0
 *
 * @package um_ext\um_math_captcha
 */

defined( 'ABSPATH' ) || exit;

require_once ABSPATH . 'wp-admin/includes/plugin.php';

$plugin_data = get_plugin_data( __FILE__, true, false );

define( 'UM_MATH_CAPTCHA_URL', plugin_dir_url( __FILE__ ) );
define( 'UM_MATH_CAPTCHA_PATH', plugin_dir_path( __FILE__ ) );
define( 'UM_MATH_CAPTCHA_PLUGIN', plugin_basename( __FILE__ ) );
define( 'UM_MATH_CAPTCHA_EXTENSION', $plugin_data['Name'] );

// Check dependencies.
if ( ! function_exists( 'um_math_captcha_check_dependencies' ) ) {
	function um_math_captcha_check_dependencies() {
		if ( ! function_exists( 'UM' ) || ! UM()->dependencies()->ultimatemember_active_check() ) {
			// Ultimate Member is not active.
			function um_math_captcha_dependencies() {
				$allowed_html = array(
					'a'      => array(
						'href'   => array(),
						'target' => true,
					),
					'strong' => array(),
					'br'     => array(),
				);
				// translators: %s - plugin name.
				echo '<div class="error"><p>' . wp_kses( sprintf( __( 'The <strong>%s</strong> extension requires the Ultimate Member plugin to be activated to work properly. You can download it <a href="https://wordpress.org/plugins/ultimate-member">here</a>', 'um-math-captcha' ), UM_MATH_CAPTCHA_EXTENSION ), $allowed_html ) . '</p></div>';
			}
			add_action( 'admin_notices', 'um_math_captcha_dependencies' );
		} else {
			require_once 'includes/class-um-math-captcha.php';
			UM()->set_class( 'Math_Captcha', true );
		}
	}
}
add_action( 'plugins_loaded', 'um_math_captcha_check_dependencies', 99 );
