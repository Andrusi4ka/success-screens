<?php
/**
 * "What's new" window.
 *
 * @package Success_Screens
 *
 * @var array $entries version => items.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="success-screens-news" role="dialog" aria-modal="true" aria-labelledby="success-screens-news-title" hidden>
	<div class="success-screens-news__backdrop"></div>
	<div class="success-screens-news__box">
		<div class="success-screens-news__head">
			<h2 class="success-screens-news__title" id="success-screens-news-title">
				<?php
				/* translators: %s: plugin version. */
				echo esc_html( sprintf( __( 'What\'s new in Success Screens %s', 'success-screens' ), SUCCESS_SCREENS_VERSION ) );
				?>
			</h2>
			<button type="button" class="success-screens-news__close" aria-label="<?php esc_attr_e( 'Close', 'success-screens' ); ?>">
				<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
			</button>
		</div>
		<div class="success-screens-news__body">
			<?php foreach ( $entries as $version => $items ) : ?>
				<?php if ( count( $entries ) > 1 ) : ?>
					<h3 class="success-screens-news__version"><?php echo esc_html( $version ); ?></h3>
				<?php endif; ?>
				<ul class="success-screens-news__list">
					<?php foreach ( $items as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
		<div class="success-screens-news__foot">
			<a href="<?php echo esc_url( SUCCESS_SCREENS_REPOSITORY . 'releases' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'All releases', 'success-screens' ); ?></a>
			<button type="button" class="button button-primary success-screens-news__done"><?php esc_html_e( 'Got it', 'success-screens' ); ?></button>
		</div>
	</div>
</div>
