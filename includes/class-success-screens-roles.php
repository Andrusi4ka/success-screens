<?php
/**
 * Which roles may use the plugin (Success Screens → Settings).
 *
 * Access is the plugin's own capability, given at run time (user_has_cap)
 * from an option and never written into the roles: deleting the plugin
 * leaves the roles as they were. Roles that manage the site
 * (manage_options) always have access.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Roles {

	const OPTION     = 'success_screens_roles';
	const ACCESS     = 'success_screens_access';
	const MANAGE     = 'manage_options';

	/** @var array|null Roles with access, as saved. */
	private static $roles = null;

	public static function init() {
		add_filter( 'user_has_cap', array( __CLASS__, 'grant' ), 10, 4 );
		foreach ( array( 'add_option_', 'update_option_', 'delete_option_' ) as $hook ) {
			add_action( $hook . self::OPTION, array( __CLASS__, 'forget' ) );
		}
	}

	/**
	 * Whether a role manages the site (always has access).
	 *
	 * @param string $role Role name.
	 * @return bool
	 */
	public static function is_full( $role ) {
		$object = get_role( $role );
		return $object && $object->has_cap( self::MANAGE );
	}

	/**
	 * The roles given access: role names.
	 *
	 * @return string[]
	 */
	public static function allowed() {
		if ( null === self::$roles ) {
			self::$roles = self::sanitize( get_option( self::OPTION, array() ) );
		}
		return self::$roles;
	}

	public static function forget() {
		self::$roles = null;
	}

	/**
	 * Keep only existing roles that do not manage the site.
	 *
	 * @param mixed $value Posted or saved: role names.
	 * @return string[]
	 */
	public static function sanitize( $value ) {
		if ( ! is_array( $value ) ) {
			return array();
		}
		$roles = wp_roles()->roles;
		$clean = array();
		foreach ( $value as $role ) {
			$role = sanitize_key( (string) $role );
			if ( isset( $roles[ $role ] ) && ! self::is_full( $role ) ) {
				$clean[] = $role;
			}
		}
		return array_values( array_unique( $clean ) );
	}

	/**
	 * user_has_cap: the access capability from the user's roles.
	 *
	 * @param array   $allcaps The user's capabilities.
	 * @param array   $caps    Asked for.
	 * @param array   $args    The check.
	 * @param WP_User $user    The user.
	 * @return array
	 */
	public static function grant( $allcaps, $caps, $args, $user ) {
		if ( ! empty( $allcaps[ self::MANAGE ] ) ) {
			$allcaps[ self::ACCESS ] = true;
			return $allcaps;
		}
		$roles = isset( $user->roles ) ? (array) $user->roles : array();
		if ( array_intersect( $roles, self::allowed() ) ) {
			$allcaps[ self::ACCESS ] = true;
		}
		return $allcaps;
	}
}
