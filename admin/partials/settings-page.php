<?php
/**
 * Settings page markup.
 *
 * Available variables: $options (array) — current plugin settings.
 *
 * @package MoserLX_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap mlx-pop-admin">
	<h1><?php esc_html_e( 'Popup by MOSERLX', 'moserlx-popup' ); ?></h1>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="mlx_pop_save">
		<?php wp_nonce_field( 'mlx_pop_save_settings', 'mlx_pop_nonce' ); ?>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Status', 'moserlx-popup' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="mlx_pop_enabled" value="1" <?php checked( ! empty( $options['enabled'] ) ); ?>>
						<?php esc_html_e( 'Show the popup on the site', 'moserlx-popup' ); ?>
					</label>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Content', 'moserlx-popup' ); ?></th>
				<td>
					<?php
					wp_editor(
						$options['content'],
						'mlx_pop_content',
						array(
							'textarea_name' => 'mlx_pop_content',
							'textarea_rows' => 12,
							'media_buttons' => true,
						)
					);
					?>
					<p class="description"><?php esc_html_e( 'Shortcodes work. Changing the content shows the popup again to visitors who had closed it.', 'moserlx-popup' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="mlx_pop_delay"><?php esc_html_e( 'Delay', 'moserlx-popup' ); ?></label></th>
				<td>
					<input type="number" id="mlx_pop_delay" name="mlx_pop_delay" min="0" max="300" class="small-text" value="<?php echo esc_attr( $options['delay'] ); ?>">
					<?php esc_html_e( 'seconds after the page loads', 'moserlx-popup' ); ?>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="mlx_pop_cookie_days"><?php esc_html_e( 'Show again after', 'moserlx-popup' ); ?></label></th>
				<td>
					<input type="number" id="mlx_pop_cookie_days" name="mlx_pop_cookie_days" min="0" max="365" class="small-text" value="<?php echo esc_attr( $options['cookie_days'] ); ?>">
					<?php esc_html_e( 'days', 'moserlx-popup' ); ?>
					<p class="description"><?php esc_html_e( 'Once a visitor closes the popup, it stays hidden for this many days. 0 = until they close the browser.', 'moserlx-popup' ); ?></p>
				</td>
			</tr>

			<tr>
				<th scope="row"><label for="mlx_pop_max_width"><?php esc_html_e( 'Max width', 'moserlx-popup' ); ?></label></th>
				<td>
					<input type="number" id="mlx_pop_max_width" name="mlx_pop_max_width" min="200" max="1200" class="small-text" value="<?php echo esc_attr( $options['max_width'] ); ?>"> px
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Logged-in users', 'moserlx-popup' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="mlx_pop_hide_logged_in" value="1" <?php checked( ! empty( $options['hide_logged_in'] ) ); ?>>
						<?php esc_html_e( 'Do not show the popup to logged-in users', 'moserlx-popup' ); ?>
					</label>
				</td>
			</tr>

			<tr>
				<th scope="row"><?php esc_html_e( 'Cache', 'moserlx-popup' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="mlx_pop_clear_cache" value="1" <?php checked( ! empty( $options['clear_cache'] ) ); ?>>
						<?php esc_html_e( 'Clear the site cache every time I save', 'moserlx-popup' ); ?>
					</label>
					<p class="description"><?php esc_html_e( 'Cached pages keep the old popup until the cache is cleared. Supports WP Super Cache, W3 Total Cache, WP Rocket, LiteSpeed, WP Fastest Cache, WP-Optimize, SiteGround, Breeze, Hummingbird, Cache Enabler and Nginx Helper.', 'moserlx-popup' ); ?></p>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>
