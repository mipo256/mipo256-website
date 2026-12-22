<?php
/**
 * Plugin Name: Mikhail Polivakha Portfolio
 * Description: Serves the single-page Astro portfolio with in-page navigation.
 * Version: 2.1.0
 * Author: Mikhail Polivakha
 */

defined( 'ABSPATH' ) || exit;

// Handle sitemap requests before Jetpack or WordPress can list the previous site.
add_action(
	'parse_request',
	static function ( $wp ) {
		if ( ! preg_match( '~^(?:(?:wp|image|news|video)-)?sitemap(?:-[0-9]+)?\.xml$~', $wp->request ) ) {
			return;
		}

		status_header( 200 );
		header( 'Content-Type: application/xml; charset=UTF-8' );
		echo '<?xml version="1.0" encoding="UTF-8"?>';
		echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
		echo '<url><loc>' . esc_xml( home_url( '/' ) ) . '</loc></url>';
		echo '</urlset>';
		exit;
	},
	0
);

// Serve static responses before WordPress redirects slugs or renders feeds.
add_action(
	'template_redirect',
	static function () {
		global $wp;

		if ( is_robots() || is_favicon() ) {
			return;
		}

		// Send bookmarks for retired pages to the matching homepage anchors.
		$path = trim( $wp->request, '/' );
		$bookmarks = array(
			'about'       => 'about',
			'talks'       => 'talks',
			'open-source' => 'open-source',
			'writing'     => 'writing',
			'articles'    => 'writing',
			'conferences' => 'talks',
		);
		if ( isset( $bookmarks[ $path ] ) ) {
			wp_safe_redirect( home_url( '/' ) . '#' . $bookmarks[ $path ], 301 );
			exit;
		}

		if ( '' !== $path || is_feed() || is_search() ) {
			wp_die(
				'Page not found. <a href="' . esc_url( home_url( '/' ) ) . '">Back to homepage</a>',
				'Page not found',
				array( 'response' => 404 )
			);
		}

		$file = __DIR__ . '/index.html';
		if ( ! is_readable( $file ) ) {
			wp_die( 'Portfolio temporarily unavailable.', '', array( 'response' => 503 ) );
		}

		status_header( 200 );
		header( 'Content-Type: text/html; charset=UTF-8' );
		readfile( $file );
		exit;
	},
	0
);

// Keep the editor available while retiring public access to legacy content.
add_filter(
	'rest_pre_dispatch',
	static function ( $result, $server, $request ) {
		if ( ! current_user_can( 'edit_posts' ) && preg_match( '~^/wp/v2/(posts|pages|media|comments|search|categories|tags)(/|$)~i', $request->get_route() ) ) {
			return new WP_Error( 'rest_no_route', 'Not found.', array( 'status' => 404 ) );
		}
		return $result;
	},
	10,
	3
);
