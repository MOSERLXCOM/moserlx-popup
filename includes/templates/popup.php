<?php
/**
 * Popup markup — printed hidden in wp_footer, shown by assets/js/popup.js.
 *
 * Available variables: $options (array) — plugin settings.
 *
 * @package MoserLX_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mlx_pop_max_width = absint( $options['max_width'] );
if ( $mlx_pop_max_width < 200 ) {
	$mlx_pop_max_width = 560;
}
?>
<div id="mlx-pop" class="mlx-pop" hidden>
	<div class="mlx-pop__overlay" data-mlx-pop-close></div>
	<div class="mlx-pop__dialog" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Popup', 'moserlx-popup' ); ?>" style="max-width: <?php echo esc_attr( $mlx_pop_max_width ); ?>px;">
		<button type="button" class="mlx-pop__close" data-mlx-pop-close aria-label="<?php esc_attr_e( 'Close', 'moserlx-popup' ); ?>">&times;</button>
		<div class="mlx-pop__content">
			<?php
			// Content was sanitized with wp_kses_post on save (manage_options only).
			// Not re-escaped here: shortcode output (e.g. contact forms) contains
			// <form>/<input> that wp_kses_post would strip — same trust model as the_content.
			echo do_shortcode( wpautop( $options['content'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	</div>
</div>
