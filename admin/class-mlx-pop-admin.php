<?php
/**
 * Admin — settings page registration, asset enqueueing, form handling.
 *
 * @package MoserLX_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the plugin settings page and handles form saves.
 */
class MLX_POP_Admin {

	/** Slug used for the settings page in the WP admin menu. */
	const MENU_SLUG = 'mlx-pop-settings';

	/**
	 * Registers all WordPress hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_notices', array( $this, 'show_saved_notice' ) );
		add_action( 'admin_post_mlx_pop_save', array( $this, 'handle_save' ) );

		// "Settings" link on the plugins list page.
		add_filter(
			'plugin_action_links_' . plugin_basename( MLX_POP_PLUGIN_FILE ),
			array( $this, 'add_action_links' )
		);
	}

	/**
	 * Registers the settings page under Settings > Popup.
	 *
	 * @return void
	 */
	public function add_menu() {
		add_options_page(
			__( 'Popup by MOSERLX', 'moserlx-popup' ),
			__( 'Popup', 'moserlx-popup' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Enqueues admin assets only on the plugin settings page.
	 *
	 * @param string $hook Current admin page hook suffix.
	 * @return void
	 */
	public function enqueue_assets( $hook ) {
		if ( 'settings_page_' . self::MENU_SLUG !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'mlx-pop-admin',
			MLX_POP_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			MLX_POP_VERSION
		);

		// Media buttons in the editor need the media modal scripts.
		wp_enqueue_media();
	}

	/**
	 * Shows a success notice after a successful settings save.
	 *
	 * @return void
	 */
	public function show_saved_notice() {
		$screen = get_current_screen();

		if ( null === $screen || 'settings_page_' . self::MENU_SLUG !== $screen->id ) {
			return;
		}

		// Read-only flag set by our own redirect; no data is changed, so no nonce needed.
		if ( isset( $_GET['mlx_pop_saved'] ) && '1' === $_GET['mlx_pop_saved'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="notice notice-success is-dismissible"><p>'
				. esc_html__( 'Settings saved.', 'moserlx-popup' )
				. '</p></div>';
		}

		if ( ! isset( $_GET['mlx_pop_purged'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$purged = sanitize_text_field( wp_unslash( $_GET['mlx_pop_purged'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'none' === $purged ) {
			echo '<div class="notice notice-warning is-dismissible"><p>'
				. esc_html__( 'No supported cache plugin was found. If the site uses another cache (e.g. a CDN or the host\'s cache), clear it manually so visitors see the changes.', 'moserlx-popup' )
				. '</p></div>';
			return;
		}

		// Only show names we know — the query arg is user-editable.
		$labels = MLX_POP_Cache::get_labels();
		$names  = array();
		foreach ( explode( ',', $purged ) as $key ) {
			if ( isset( $labels[ $key ] ) ) {
				$names[] = $labels[ $key ];
			}
		}

		if ( $names ) {
			echo '<div class="notice notice-info is-dismissible"><p>'
				/* translators: %s: comma-separated list of cache plugin names. */
				. esc_html( sprintf( __( 'Cache cleared: %s', 'moserlx-popup' ), implode( ', ', $names ) ) )
				. '</p></div>';
		}
	}

	/**
	 * Processes the settings form POST and redirects back.
	 *
	 * Hooked to admin_post_mlx_pop_save — only fires for logged-in users.
	 *
	 * @return void
	 */
	public function handle_save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'moserlx-popup' ) );
		}

		check_admin_referer( 'mlx_pop_save_settings', 'mlx_pop_nonce' );

		$settings = array(
			'enabled'        => isset( $_POST['mlx_pop_enabled'] ),
			// wp_kses_post allows standard HTML (headings, links, images, lists) but strips scripts.
			'content'        => isset( $_POST['mlx_pop_content'] )
				? wp_kses_post( wp_unslash( $_POST['mlx_pop_content'] ) )
				: '',
			'delay'          => isset( $_POST['mlx_pop_delay'] )
				? min( 300, absint( $_POST['mlx_pop_delay'] ) )
				: 3,
			'cookie_days'    => isset( $_POST['mlx_pop_cookie_days'] )
				? min( 365, absint( $_POST['mlx_pop_cookie_days'] ) )
				: 7,
			'max_width'      => isset( $_POST['mlx_pop_max_width'] )
				? max( 200, min( 1200, absint( $_POST['mlx_pop_max_width'] ) ) )
				: 560,
			'hide_logged_in' => isset( $_POST['mlx_pop_hide_logged_in'] ),
			'clear_cache'    => isset( $_POST['mlx_pop_clear_cache'] ),
		);

		MLX_POP_Options::update( $settings );

		$args = array( 'mlx_pop_saved' => '1' );

		// Purge on every save, even with no changes: pages cached before the plugin
		// was enabled are stale too, and "Save" is the obvious way to fix that.
		if ( $settings['clear_cache'] ) {
			$purged = MLX_POP_Cache::purge_all();
			// Report back which caches were cleared; 'none' = no supported cache plugin found.
			$args['mlx_pop_purged'] = $purged ? implode( ',', $purged ) : 'none';
		}

		wp_safe_redirect(
			add_query_arg(
				$args,
				admin_url( 'options-general.php?page=' . self::MENU_SLUG )
			)
		);
		exit;
	}

	/**
	 * Renders the settings page.
	 *
	 * @return void
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$options = MLX_POP_Options::get_all();

		require MLX_POP_PLUGIN_DIR . 'admin/partials/settings-page.php';
	}

	/**
	 * Adds a "Settings" link to the plugin row on the Plugins screen.
	 *
	 * @param array $links Existing plugin action links.
	 * @return array
	 */
	public function add_action_links( $links ) {
		if ( ! is_array( $links ) ) {
			$links = array();
		}

		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=' . self::MENU_SLUG ) ),
			esc_html__( 'Settings', 'moserlx-popup' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}
}
