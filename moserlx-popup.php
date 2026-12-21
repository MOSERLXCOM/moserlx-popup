<?php
/**
 * Plugin Name: Popup by MOSERLX
 * Plugin URI:  https://moserlx.com
 * Description: Shows a simple popup on the frontend with a delay and a "don't show again for N days" cookie.
 * Version:     1.1.2
 * Author:      MOSERLX Team
 * Author URI:  https://moserlx.com
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: moserlx-popup
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP:      7.4
 * Update URI:        https://github.com/MOSERLXCOM/moserlx-popup
 *
 * @package MoserLX_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MLX_POP_VERSION', '1.1.2' );
define( 'MLX_POP_PLUGIN_FILE', __FILE__ );
define( 'MLX_POP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MLX_POP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Initialize Plugin Update Checker — checks GitHub Releases for new versions.
if ( file_exists( MLX_POP_PLUGIN_DIR . 'includes/update/load-v5p7.php' ) ) {
	require_once MLX_POP_PLUGIN_DIR . 'includes/update/load-v5p7.php';
	$mlx_pop_updater = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
		'https://github.com/MOSERLXCOM/moserlx-popup/',
		__FILE__,
		'moserlx-popup'
	);
	$mlx_pop_updater->setBranch( 'main' );
	$mlx_pop_updater->getVcsApi()->enableReleaseAssets();
}

require_once MLX_POP_PLUGIN_DIR . 'includes/class-mlx-pop-options.php';
require_once MLX_POP_PLUGIN_DIR . 'includes/class-mlx-pop-frontend.php';

if ( is_admin() ) {
	require_once MLX_POP_PLUGIN_DIR . 'includes/class-mlx-pop-cache.php';
	require_once MLX_POP_PLUGIN_DIR . 'admin/class-mlx-pop-admin.php';
}

/**
 * Bootstraps the plugin after all plugins are loaded.
 *
 * @return void
 */
function mlx_pop_init() {
	load_plugin_textdomain(
		'moserlx-popup',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

	$frontend = new MLX_POP_Frontend();
	$frontend->init();

	if ( is_admin() ) {
		$admin = new MLX_POP_Admin();
		$admin->init();
	}
}
add_action( 'plugins_loaded', 'mlx_pop_init' );
