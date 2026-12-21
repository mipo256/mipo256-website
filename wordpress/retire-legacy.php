<?php
/**
 * One-time migration for the five published records on the original site.
 * Private visibility also retires these from WordPress.com Reader and its API.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_loaded',
	static function () {
		if ( 'mpolivaha.com' !== wp_parse_url( home_url(), PHP_URL_HOST ) || get_option( 'mipo256_legacy_retired' ) ) {
			return;
		}

		$legacy = array(
			1   => 'about',
			152 => 'articles',
			160 => 'conferences',
			2   => 'hello-world',
			440 => 'having-a-single-assertion-for-test-dont',
		);

		foreach ( $legacy as $id => $slug ) {
			$post = get_post( $id );
			if ( ! $post || $slug !== $post->post_name || 'publish' !== $post->post_status ) {
				continue;
			}

			// A logged-out request can trigger this migration. Keep the saved
			// HTML intact even if WordPress filters embeds for the current visitor.
			$preserve_content = static function ( $data, $args ) use ( $post ) {
				if ( (int) ( $args['ID'] ?? 0 ) === $post->ID ) {
					foreach ( array( 'post_title', 'post_content', 'post_excerpt' ) as $field ) {
						$data[ $field ] = wp_slash( $post->$field );
					}
				}
				return $data;
			};
			add_filter( 'wp_insert_post_data', $preserve_content, PHP_INT_MAX, 2 );
			$result = wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'private',
				),
				true
			);
			remove_filter( 'wp_insert_post_data', $preserve_content, PHP_INT_MAX );
			if ( is_wp_error( $result ) ) {
				return;
			}
		}

		update_option( 'mipo256_legacy_retired', 1 );
	}
);
