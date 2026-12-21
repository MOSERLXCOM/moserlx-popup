<?php
/**
 * Cache helper — purges full-page caches of common caching plugins.
 *
 * @package MoserLX_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Purges page caches so popup changes show up immediately.
 *
 * The popup markup is printed into every page, so a cached page keeps the old
 * popup (or none at all) until the cache expires. Each purge is guarded by a
 * function/class check, so missing plugins are simply skipped.
 */
class MLX_POP_Cache {

	/**
	 * Returns the human-readable names of the supported caching plugins.
	 *
	 * Keys are used in the admin redirect to report what was purged.
	 *
	 * @return array<string, string>
	 */
	public static function get_labels() {
		return array(
			'wp-super-cache'   => 'WP Super Cache',
			'w3-total-cache'   => 'W3 Total Cache',
			'wp-rocket'        => 'WP Rocket',
			'litespeed'        => 'LiteSpeed Cache',
			'wp-fastest-cache' => 'WP Fastest Cache',
			'wp-optimize'      => 'WP-Optimize',
			'sg-optimizer'     => 'SiteGround Optimizer',
			'breeze'           => 'Breeze',
			'hummingbird'      => 'Hummingbird',
			'cache-enabler'    => 'Cache Enabler',
			'nginx-helper'     => 'Nginx Helper',
		);
	}

	/**
	 * Purges every supported page cache that is active on this site.
	 *
	 * Purges the whole cache: the popup appears on every page, so there is no
	 * narrower set of URLs to target. On large shops the cache then rebuilds as
	 * visitors arrive — acceptable because this only runs when settings change.
	 *
	 * @return string[] Keys (from get_labels()) of the caches that were purged.
	 */
	public static function purge_all() {
		$purged = array();

		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
			$purged[] = 'wp-super-cache';
		}

		if ( function_exists( 'w3tc_flush_all' ) ) {
			w3tc_flush_all();
			$purged[] = 'w3-total-cache';
		}

		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
			$purged[] = 'wp-rocket';
		}

		if ( defined( 'LSCWP_V' ) ) {
			do_action( 'litespeed_purge_all' );
			$purged[] = 'litespeed';
		}

		if ( function_exists( 'wpfc_clear_all_cache' ) ) {
			wpfc_clear_all_cache( true );
			$purged[] = 'wp-fastest-cache';
		}

		if ( function_exists( 'wpo_cache_flush' ) ) {
			wpo_cache_flush();
			$purged[] = 'wp-optimize';
		}

		if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
			sg_cachepress_purge_cache();
			$purged[] = 'sg-optimizer';
		}

		if ( class_exists( 'Breeze_Admin' ) ) {
			do_action( 'breeze_clear_all_cache' );
			$purged[] = 'breeze';
		}

		if ( class_exists( 'WP_Hummingbird' ) ) {
			do_action( 'wphb_clear_page_cache' );
			$purged[] = 'hummingbird';
		}

		if ( class_exists( 'Cache_Enabler' ) ) {
			do_action( 'cache_enabler_clear_complete_cache' );
			$purged[] = 'cache-enabler';
		}

		if ( class_exists( 'Nginx_Helper' ) ) {
			do_action( 'rt_nginx_helper_purge_all' );
			$purged[] = 'nginx-helper';
		}

		/**
		 * Fires after the popup plugin purged page caches.
		 *
		 * Hook here to purge a cache we don't support (e.g. a CDN).
		 *
		 * @param string[] $purged Keys of the caches that were purged.
		 */
		do_action( 'mlx_pop_cache_purged', $purged );

		return $purged;
	}
}
