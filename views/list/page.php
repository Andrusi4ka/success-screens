<?php
/**
 * All Screens: tiles.
 *
 * @package Success_Screens
 *
 * @var WP_Post[] $screens The screens.
 * @var int       $trash   How many are in the Trash.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$new_url = admin_url( Success_Screens_List_Page::new_url() );
?>
<div class="wrap ss-list">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Success Screens', 'success-screens' ); ?></h1>
	<a href="<?php echo esc_url( $new_url ); ?>" class="page-title-action"><?php esc_html_e( 'Add New Screen', 'success-screens' ); ?></a>
	<?php if ( $trash ) : ?>
		<a class="ss-list__trash" href="<?php echo esc_url( admin_url( 'edit.php?post_status=trash&post_type=' . Success_Screens_Post_Type::POST_TYPE ) ); ?>">
			<?php
			/* translators: %d: number of screens in the Trash. */
			echo esc_html( sprintf( __( 'Trash (%d)', 'success-screens' ), $trash ) );
			?>
		</a>
	<?php endif; ?>
	<hr class="wp-header-end">

	<div class="ss-tiles">
		<?php foreach ( $screens as $screen ) : ?>
			<?php success_screens_view( 'list/tile', array( 'screen' => $screen ) ); ?>
		<?php endforeach; ?>
		<a class="ss-tile ss-tile--add" href="<?php echo esc_url( $new_url ); ?>">
			<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Add new screen', 'success-screens' ); ?></span>
		</a>
	</div>
</div>
