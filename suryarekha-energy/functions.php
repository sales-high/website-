<?php
/**
 * Suryarekha Energy theme bootstrap.
 *
 * @package Suryarekha
 */

defined( 'ABSPATH' ) || exit;

define( 'SURYA_VERSION', '1.0.0' );
define( 'SURYA_DIR', get_template_directory() );
define( 'SURYA_URI', get_template_directory_uri() );

require_once SURYA_DIR . '/inc/setup.php';
require_once SURYA_DIR . '/inc/customizer.php';
require_once SURYA_DIR . '/inc/post-types.php';
require_once SURYA_DIR . '/inc/forms.php';
require_once SURYA_DIR . '/inc/calculator.php';
require_once SURYA_DIR . '/inc/starter-content.php';
