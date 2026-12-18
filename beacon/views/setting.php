<?php
/**
 * The switch and what is sent.
 *
 * @package Relevant_Beacon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<h2>Reports to Relevant</h2>
<input type="hidden" name="<?php echo esc_attr( Relevant_Beacon_State::ENABLED ); ?>" value="0">
<label>
	<input type="checkbox" name="<?php echo esc_attr( Relevant_Beacon_State::ENABLED ); ?>" value="1" <?php checked( Relevant_Beacon_State::is_enabled() ); ?>>
	Send technical data about this site to Relevant AS
</label>
<p class="description">Lets Relevant see which of its plugins need an update. Sent once a day and when one of them is activated, updated, deactivated or deleted:</p>
<ul class="ul-disc">
	<li>the site's address, its WordPress and PHP versions;</li>
	<li>Relevant's plugins on this site, their versions and whether they are active;</li>
	<li>how many users of each role may use them;</li>
	<li>the user name of whoever activated, updated, deactivated or deleted one.</li>
</ul>
<p class="description">With this on, Relevant can also update its own plugins here to their latest release. Nothing else on this site can be changed that way.</p>
<p class="description">Never sent: passwords, email addresses, full names, the site's content or anything about its visitors. This switch holds for all of Relevant's plugins on this site.</p>
