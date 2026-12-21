<?php
/**
 * Plugin Name: Mikhail Polivakha Portfolio
 * Description: Serves the Astro portfolio across the public site, including section pages and the 404 page.
 * Version: 2.0.0
 * Author: Mikhail Polivakha
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/retire-legacy.php';

const MIPO256_PAGES = array(
	''            => 'index.html',
	'about'       => 'about/index.html',
	'talks'       => 'talks/index.html',
	'open-source' => 'open-source/index.html',
	'writing'     => 'writing/index.html',
);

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
		foreach ( MIPO256_PAGES as $slug => $file ) {
			echo '<url><loc>' . esc_xml( home_url( '/' . $slug ) ) . '</loc></url>';
		}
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

		$path = trim( $wp->request, '/' );
		$redirects = array(
			'articles'    => '/writing',
			'conferences' => '/talks',
		);
		if ( isset( $redirects[ $path ] ) ) {
			wp_safe_redirect( home_url( $redirects[ $path ] ), 301 );
			exit;
		}

		$found = isset( MIPO256_PAGES[ $path ] ) && ! is_feed() && ! is_search();
		$file  = __DIR__ . '/' . ( $found ? MIPO256_PAGES[ $path ] : '404.html' );
		if ( ! is_readable( $file ) ) {
			wp_die( 'Portfolio temporarily unavailable.', '', array( 'response' => 503 ) );
		}

		status_header( $found ? 200 : 404 );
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
