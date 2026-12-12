<?php
/**
 * Metabox "Math Captcha" on wp-admin > Ultimate Member > Forms > Edit
 *
 * @package um_ext\um_math_captcha\admin\templates
 *
 * @var array   $box
 * @var WP_Post $post
 */

defined( 'ABSPATH' ) || exit;

global $post;

$form_id = $post->ID;

$fields = array(
	array(
		'id'      => '_um_register_math_captcha',
		'type'    => 'select',
		'label'   => __( 'Display on this form', 'um-math-captcha' ),
		'value'   => (int) get_post_meta( $form_id, '_um_register_math_captcha', true ),
		'options' => array(
			0 => __( 'Yes', 'um-math-captcha' ),
			1 => __( 'No', 'um-math-captcha' ),
		),
	),
	array(
		'id'          => '_um_register_math_captcha_label',
		'type'        => 'text',
		'label'       => __( 'Label', 'um-math-captcha' ),
		'tooltip'     => __( 'Leave blank to use the default text.', 'um-math-captcha' ),
		'value'       => (string) get_post_meta( $form_id, '_um_register_math_captcha_label', true ),
		'placeholder' => __( 'Solve this simple Math: ', 'um-math-captcha' ),
		'conditional' => array( '_um_register_math_captcha', '!=', '1' ),
	),
	array(
		'id'          => '_um_register_math_captcha_placeholder',
		'type'        => 'text',
		'label'       => __( 'Placeholder', 'um-math-captcha' ),
		'tooltip'     => __( 'Leave blank to use the default text.', 'um-math-captcha' ),
		'value'       => (string) get_post_meta( $form_id, '_um_register_math_captcha_placeholder', true ),
		'placeholder' => __( 'Your answer...', 'um-math-captcha' ),
		'conditional' => array( '_um_register_math_captcha', '!=', '1' ),
	),
	array(
		'id'          => '_um_register_math_captcha_help',
		'type'        => 'text',
		'label'       => __( 'Help Text', 'um-math-captcha' ),
		'value'       => (string) get_post_meta( $form_id, '_um_register_math_captcha_help', true ),
		'conditional' => array( '_um_register_math_captcha', '!=', '1' ),
	),
);

$help_link = 'https://github.com/umdevelopera/um-math-captcha';
?>

<div class="um-admin-metabox">

	<?php
	UM()->admin_forms(
		array(
			'class'     => 'um-form-register-math-captcha um-top-label',
			'prefix_id' => 'form',
			'fields'    => $fields,
		)
	)->render_form();
	?>

	<div class="clear"></div>
	<p>
		<?php esc_html_e( 'For a description of this feature, see', 'um-math-captcha' ); ?>
		<a href="<?php echo esc_url( $help_link ); ?>" title="<?php esc_attr_e( 'Documentation', 'um-math-captcha' ); ?>" target="_blank"><?php esc_html_e( 'here', 'um-math-captcha' ); ?></a>
	</p>
</div>