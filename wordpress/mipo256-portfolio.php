<?php
/**
 * Plugin Name: Mikhail Polivakha Portfolio
 * Description: Displays the Astro portfolio on the front page and leaves other pages to the active theme.
 * Version: 1.0.0
 * Author: Mikhail Polivakha
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'template_include',
	static function ( $template ) {
		if ( ! is_front_page() || is_paged() || is_feed() || is_preview() || is_customize_preview() ) {
			return $template;
		}

		$portfolio = __DIR__ . '/index.html';
		return is_readable( $portfolio ) ? $portfolio : $template;
	},
	99
);
