<?php
/**
 * Settings page template.
 *
 * @package Success_Screens
 *
 * @var array    $roles   wp_roles()->roles.
 * @var string[] $allowed Roles with access.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap success-screens-settings">
	<h1><?php esc_html_e( 'Success Screens settings', 'success-screens' ); ?></h1>
	<?php settings_errors(); ?>
	<form method="post" action="options.php" data-success-screens-unsaved>
		<?php settings_fields( Success_Screens_Roles_Page::GROUP ); ?>
		<h2><?php esc_html_e( 'Access', 'success-screens' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Roles that may create, edit and delete success screens. Administrators always have access, and only they open this page.', 'success-screens' ); ?></p>
		<table class="widefat striped success-screens-settings__roles">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Role', 'success-screens' ); ?></th>
					<th scope="col" class="success-screens-settings__check"><?php esc_html_e( 'Access', 'success-screens' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $roles as $role => $data ) : ?>
					<?php
					$full = Success_Screens_Roles::is_full( $role );
					$name = translate_user_role( $data['name'] );
					?>
					<tr>
						<th scope="row">
							<label for="<?php echo esc_attr( 'success-screens-role-' . $role ); ?>"><?php echo esc_html( $name ); ?></label>
							<?php if ( $full ) : ?>
								<span class="success-screens-settings__always"><?php esc_html_e( 'always', 'success-screens' ); ?></span>
							<?php endif; ?>
						</th>
						<td class="success-screens-settings__check">
							<?php if ( $full ) : ?>
								<input type="checkbox" id="<?php echo esc_attr( 'success-screens-role-' . $role ); ?>" checked disabled>
							<?php else : ?>
								<input type="checkbox" id="<?php echo esc_attr( 'success-screens-role-' . $role ); ?>" name="<?php echo esc_attr( Success_Screens_Roles::OPTION ); ?>[]" value="<?php echo esc_attr( $role ); ?>" <?php checked( in_array( $role, $allowed, true ) ); ?>>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php Relevant_Beacon_Setting::render(); ?>
		<?php submit_button(); ?>
	</form>
</div>
