<?php
/**
 * Frontend — enqueues popup assets and prints the popup markup.
 *
 * @package MoserLX_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Decides whether the popup should be output and renders it in the footer.
 */
class MLX_POP_Frontend {

	/**
	 * Cached result of should_display() for the current request.
	 *
	 * @var bool|null
	 */
	private $display = null;

	/**
	 * Registers all WordPress hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_popup' ) );
	}

	/**
	 * Whether the popup should be output on the current request.
	 *
	 * The "visitor already closed it" check is NOT done here — it happens in JS
	 * via a cookie, so full-page caching keeps working.
	 *
	 * @return bool
	 */
	public function should_display() {
		// Called from both wp_enqueue_scripts and wp_footer — compute once per request.
		if ( null !== $this->display ) {
			return $this->display;
		}

		$this->display = false;

		if ( is_admin() || wp_doing_ajax() || is_feed() || is_embed() ) {
			return false;
		}

		$options = MLX_POP_Options::get_all();
		$content = trim( (string) $options['content'] );

		if ( empty( $options['enabled'] ) || '' === $content ) {
			return false;
		}

		if ( ! empty( $options['hide_logged_in'] ) && is_user_logged_in() ) {
			return false;
		}

		/**
		 * Filters whether the popup is shown on the current request.
		 *
		 * @param bool  $display Whether to display the popup.
		 * @param array $options Plugin settings.
		 */
		$this->display = (bool) apply_filters( 'mlx_pop_should_display', true, $options );

		return $this->display;
	}

	/**
	 * Returns a short hash of the popup content, used in the cookie name.
	 *
	 * Changing the content changes the hash, so visitors who closed the old
	 * popup will see the new one.
	 *
	 * @param string $content Popup HTML.
	 * @return string 8-char hex hash.
	 */
	public static function content_hash( $content ) {
		return substr( md5( (string) $content ), 0, 8 );
	}

	/**
	 * Enqueues popup CSS/JS only when the popup will be output.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		if ( ! $this->should_display() ) {
			return;
		}

		$options = MLX_POP_Options::get_all();

		wp_enqueue_style(
			'mlx-pop',
			MLX_POP_PLUGIN_URL . 'assets/css/popup.css',
			array(),
			MLX_POP_VERSION
		);

		wp_enqueue_script(
			'mlx-pop',
			MLX_POP_PLUGIN_URL . 'assets/js/popup.js',
			array(),
			MLX_POP_VERSION,
			true
		);

		wp_localize_script(
			'mlx-pop',
			'mlxPop',
			array(
				'delay'      => absint( $options['delay'] ),
				'cookieDays' => absint( $options['cookie_days'] ),
				'cookieName' => 'mlx_pop_closed_' . self::content_hash( $options['content'] ),
			)
		);
	}

	/**
	 * Prints the (initially hidden) popup markup in the footer.
	 *
	 * @return void
	 */
	public function render_popup() {
		if ( ! $this->should_display() ) {
			return;
		}

		$options = MLX_POP_Options::get_all();

		require MLX_POP_PLUGIN_DIR . 'includes/templates/popup.php';
	}
}
