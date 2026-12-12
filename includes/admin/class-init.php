<?php
/**
 * Class um_ext\um_math_captcha\admin\Init
 * Admin dashboard functionality.
 *
 * @package um_ext\um_math_captcha\admin
 */

namespace um_ext\um_math_captcha\admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class um_ext\um_math_captcha\admin\Init
 *
 * Call it this way: UM()->Math_Captcha()->admin()
 *
 * @package um_ext\um_math_captcha\admin
 */
class Init {

	/**
	 * Class constructor
	 */
	public function __construct() {
		// Metaboxes.
		add_action( 'load-post.php', array( $this, 'metabox' ), 9 );
		add_action( 'load-post-new.php', array( $this, 'metabox' ), 9 );

		// Plugins table.
		add_action( 'pre_current_active_plugins', array( $this, 'plugin' ) );

		// Site Health Info.
		add_action( 'site_health_tab_content', array( $this, 'site_health' ), 5 );
	}

	/**
	 * Metaboxes.
	 *
	 * Hooked: load-post.php - 9
	 * Hooked: load-post-new.php - 9
	 *
	 * @return Metabox
	 */
	public function metabox() {
		if ( empty( UM()->classes['um_ext\um_math_captcha\admin\Metabox'] ) ) {
			UM()->classes['um_ext\um_math_captcha\admin\Metabox'] = new Metabox();
		}
		return UM()->classes['um_ext\um_math_captcha\admin\Metabox'];
	}

	/**
	 * Plugins table.
	 *
	 * Hooked: pre_current_active_plugins - 10
	 *
	 * @return Plugin
	 */
	public function plugin() {
		if ( empty( UM()->classes['um_ext\um_math_captcha\admin\Plugin'] ) ) {
			UM()->classes['um_ext\um_math_captcha\admin\Plugin'] = new Plugin();
		}
		return UM()->classes['um_ext\um_math_captcha\admin\Plugin'];
	}

	/**
	 * Site Health info.
	 *
	 * Hooked: site_health_tab_content - 5
	 *
	 * @return Site_Health
	 */
	public function site_health() {
		if ( empty( UM()->classes['um_ext\um_math_captcha\admin\site_health'] ) ) {
			UM()->classes['um_ext\um_math_captcha\admin\site_health'] = new Site_Health();
		}
		return UM()->classes['um_ext\um_math_captcha\admin\site_health'];
	}
}
