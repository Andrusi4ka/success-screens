<?php
/**
 * Puts a signal together (plugin-monitor/docs/protocol.md).
 *
 * @package Relevant_Beacon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Beacon_Signal {

	/**
	 * @param array $identity Relevant_Beacon_Identity::get().
	 * @return array
	 */
	public static function build( $identity ) {
		$signal = array(
			'protocol' => 1,
			'site_id'  => $identity['site_id'],
			'sent_at'  => (int) round( microtime( true ) * 1000 ),
			'site'     => array(
				'url'         => home_url(),
				'wp_version'  => get_bloginfo( 'version' ),
				'php_version' => PHP_VERSION,
				'environment' => self::environment(),
			),
			'plugins'  => self::plugins(),
			'events'   => self::events(),
		);
		if ( '' !== $identity['previous_url'] ) {
			$signal['previous_url'] = $identity['previous_url'];
		}
		return $signal;
	}

	/**
	 * @return array[] Without the user names that beacon 1.0.0 wrote down.
	 */
	private static function events() {
		$out = array();
		foreach ( Relevant_Beacon_State::queue() as $event ) {
			unset( $event['user'] );
			$out[] = $event;
		}
		return $out;
	}

	/**
	 * @return array[]
	 */
	private static function plugins() {
		$running = Relevant_Beacon_Loader::plugins();
		$out     = array();
		foreach ( Relevant_Beacon_State::plugins() as $slug => $plugin ) {
			$is_active = 'active' === $plugin['status'] && isset( $running[ $slug ] );
			$out[]     = array(
				'slug'    => (string) $slug,
				'name'    => $plugin['name'],
				'version' => $plugin['version'],
				'status'  => $plugin['status'],
				'access'  => (object) ( $is_active ? Relevant_Beacon_Access::count( $running[ $slug ]['capability'] ) : array() ),
			);
		}
		return $out;
	}

	/**
	 * WordPress says "production" unless told otherwise, also on a computer.
	 *
	 * @return string
	 */
	private static function environment() {
		$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		return preg_match( '/(^|\.)(localhost|local|test)$|^127\./', $host ) ? 'local' : wp_get_environment_type();
	}
}
