<?php
/** The beacon (beacon/): what it notices, what it sends, and when it does not. */

class Test_Relevant_Beacon extends WP_UnitTestCase {

	const SLUG = 'success-screens';

	/** @var string The centre's key pair. */
	private $keys;

	/** @var array The signals the centre got: body, token. */
	private $sent = array();

	/** @var array What the centre answers, in turn: status, body. The last one stays. */
	private $answers = array( array( 200, array( 'ok' => true ) ) );

	/** @var array|null The address file; null when GitHub does not answer. */
	private $file;

	public function set_up() {
		parent::set_up();
		$this->keys = sodium_crypto_sign_keypair();
		$this->file = $this->address_file( 'https://center.example/wp-json/plugin-monitor/v1/', 100 );
		add_filter( 'pre_http_request', array( $this, 'http' ), 10, 3 );
		Relevant_Beacon_Loader::boot();
		if ( ! has_action( 'activated_plugin', array( 'Relevant_Beacon_Hooks', 'activated' ) ) ) {
			// Booted once, but the test suite takes the hooks away after each test.
			Relevant_Beacon_Sender::init();
			Relevant_Beacon_Hooks::init();
			Relevant_Beacon_Setting::init();
		}
		$this->configure( base64_encode( sodium_crypto_sign_publickey( $this->keys ) ) );
	}

	public function test_the_beacon_ships_with_its_centre() {
		$config = require SUCCESS_SCREENS_DIR . 'beacon/config.php';
		$this->assertSame( 32, strlen( base64_decode( $config['public_key'], true ) ) );
		$this->assertStringStartsWith( 'https://raw.githubusercontent.com/Andrusi4ka/', $config['address_file'] );
	}

	private function configure( $key ) {
		Relevant_Beacon_Address::configure( array( 'address_file' => 'https://github.example/address.json', 'public_key' => $key ) );
	}

	private function address_file( $address, $issued ) {
		$message   = "plugin-monitor\naddress\n1\n" . $address . "\n" . $issued;
		$signature = base64_encode( sodium_crypto_sign_detached( $message, sodium_crypto_sign_secretkey( $this->keys ) ) );
		return array( 'protocol' => 1, 'address' => $address, 'issued' => $issued, 'signature' => $signature );
	}

	public function http( $response, $args, $url ) {
		if ( 'https://github.example/address.json' === $url ) {
			return $this->file ? $this->response( 200, $this->file ) : new WP_Error( 'http', 'down' );
		}
		if ( '/signal' !== substr( $url, -7 ) ) {
			return new WP_Error( 'http', 'WordPress itself, not the beacon' );
		}
		$this->sent[] = array( 'url' => $url, 'body' => json_decode( $args['body'], true ), 'token' => $args['headers']['X-Plugin-Monitor-Token'] );
		$answer       = count( $this->answers ) > 1 ? array_shift( $this->answers ) : $this->answers[0];
		return $answer ? $this->response( $answer[0], $answer[1] ) : new WP_Error( 'http', 'down' );
	}

	private function response( $status, $body ) {
		return array( 'response' => array( 'code' => $status, 'message' => '' ), 'body' => wp_json_encode( $body ), 'headers' => array(), 'cookies' => array(), 'filename' => null );
	}

	private function basename() {
		return plugin_basename( SUCCESS_SCREENS_FILE );
	}

	private function log_in() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator', 'user_login' => 'ola' ) ) );
	}

	private function last() {
		return end( $this->sent )['body'];
	}

	public function test_a_running_plugin_is_reported_once() {
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		$this->assertCount( 1, $this->sent );
		$this->assertSame( 'https://center.example/wp-json/plugin-monitor/v1/signal', $this->sent[0]['url'] );
		$this->assertMatchesRegularExpression( '/\A[a-f0-9]{64}\z/', $this->sent[0]['token'] );
		$plugin = $this->last()['plugins'][0];
		$this->assertSame( array( self::SLUG, SUCCESS_SCREENS_VERSION, 'active' ), array( $plugin['slug'], $plugin['version'], $plugin['status'] ) );
		$this->assertStringStartsWith( 'Ready-made success screens for WPForms', $plugin['description'], 'as on Plugins' );
		$this->assertSame( 'Relevant AS', $plugin['author'] );
		$this->assertSame( array( 'Andrusi4ka/success-screens', '6.5', '7.4' ), array( $plugin['repository'], $plugin['requires'], $plugin['requires_php'] ), 'from the readme' );
		$this->assertSame( SUCCESS_SCREENS_VERSION, $plugin['changelog'][0]['version'] );
		$this->assertLessThanOrEqual( Relevant_Beacon_Signal::CHANGES, count( $plugin['changelog'] ) );
		$this->assertSame( 'docs/screenshot.png', $plugin['screenshots'][0]['path'], 'the pictures of its README.md' );
		$this->assertNotFalse( wp_next_scheduled( Relevant_Beacon_Sender::DAILY ) );
	}

	public function test_an_update_wordpress_offers_is_reported() {
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		$this->assertSame( '', $this->last()['plugins'][0]['available'] );
		set_site_transient( 'update_plugins', (object) array( 'response' => array( $this->basename() => (object) array( 'new_version' => '9.0.0' ) ) ) );
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		delete_site_transient( 'update_plugins' );
		$this->assertCount( 2, $this->sent, 'sent at once, not the next day' );
		$this->assertSame( '9.0.0', $this->last()['plugins'][0]['available'] );
	}

	public function test_activation_names_the_role_and_nobody() {
		$this->log_in();
		do_action( 'activated_plugin', $this->basename(), false );
		Relevant_Beacon_Sender::send_if_due();
		do_action( 'deactivated_plugin', $this->basename(), false );
		do_action( 'activated_plugin', $this->basename(), false );
		Relevant_Beacon_Sender::send_if_due();
		$this->assertSame( array( 'installed' ), wp_list_pluck( $this->sent[0]['body']['events'], 'type' ) );
		$this->assertSame( array( 'deactivated', 'activated' ), wp_list_pluck( $this->last()['events'], 'type' ) );
		$this->assertSame( array( 'administrator', 'user' ), array( $this->last()['events'][0]['role'], $this->last()['events'][0]['source'] ) );
		$this->assertStringNotContainsString( '"ola"', wp_json_encode( $this->sent ) );
		$this->assertSame( array(), Relevant_Beacon_State::queue() );
	}

	public function test_other_plugins_are_no_business_of_it() {
		do_action( 'activated_plugin', 'akismet/akismet.php', false );
		do_action( 'deactivated_plugin', 'akismet/akismet.php', false );
		$this->assertSame( array( array(), array() ), array( Relevant_Beacon_State::queue(), Relevant_Beacon_State::plugins() ) );
	}

	public function test_deactivating_the_last_one_reports_and_clears_the_schedule() {
		Relevant_Beacon_Hooks::look();
		do_action( 'deactivated_plugin', $this->basename(), false );
		Relevant_Beacon_Sender::send_if_due();
		$this->assertSame( 'inactive', $this->last()['plugins'][0]['status'] );
		$this->assertFalse( wp_next_scheduled( Relevant_Beacon_Sender::DAILY ) );
	}

	public function test_an_update_is_seen_on_the_disk() {
		$this->log_in();
		$dir = WP_PLUGIN_DIR . '/beacon-fixture';
		wp_mkdir_p( $dir );
		file_put_contents( $dir . '/beacon-fixture.php', "<?php\n/* Plugin Name: Fixture\n * Version: 1.3.0\n */" );
		Relevant_Beacon_State::set_plugin( 'beacon-fixture', array( 'basename' => 'beacon-fixture/beacon-fixture.php', 'name' => 'Fixture', 'version' => '1.2.0', 'status' => 'active' ) );
		// Without WordPress's own listeners, which ask wordpress.org.
		remove_all_actions( 'upgrader_process_complete' );
		add_action( 'upgrader_process_complete', array( 'Relevant_Beacon_Hooks', 'upgraded' ), 10, 2 );
		do_action( 'upgrader_process_complete', null, array( 'type' => 'plugin', 'action' => 'update' ) );
		do_action( 'upgrader_process_complete', null, array( 'type' => 'theme', 'action' => 'update' ) );
		unlink( $dir . '/beacon-fixture.php' );
		rmdir( $dir );
		$events = Relevant_Beacon_State::queue();
		$this->assertCount( 1, $events );
		$this->assertSame( array( 'updated', '1.2.0', '1.3.0', 'administrator' ), array( $events[0]['type'], $events[0]['from'], $events[0]['to'], $events[0]['role'] ) );
		// Its folder is gone now: noticed as deleted.
		Relevant_Beacon_Hooks::look();
		$this->assertSame( 'deleted', Relevant_Beacon_State::plugins()['beacon-fixture']['status'] );
		Relevant_Beacon_Sender::send_if_due();
		$this->assertArrayNotHasKey( 'beacon-fixture', Relevant_Beacon_State::plugins() );
	}

	public function test_events_wait_while_the_centre_is_down() {
		$this->answers = array( null );
		do_action( 'activated_plugin', $this->basename(), false );
		Relevant_Beacon_Sender::send_if_due();
		$id = Relevant_Beacon_State::queue()[0]['id'];
		$this->assertEqualsWithDelta( time() + 600, wp_next_scheduled( Relevant_Beacon_Sender::RETRY ), 5 );
		$this->answers = array( array( 200, array( 'ok' => true ) ) );
		do_action( Relevant_Beacon_Sender::RETRY );
		$this->assertSame( $id, $this->last()['events'][0]['id'] );
		$this->assertSame( array(), Relevant_Beacon_State::queue() );
		$this->assertFalse( get_option( Relevant_Beacon_Sender::FAILED ) );
	}

	public function test_it_gives_up_after_three_tries_until_the_next_day() {
		$this->answers = array( array( 500, array() ) );
		Relevant_Beacon_Hooks::look();
		$delays = array();
		for ( $i = 0; $i < 4; $i++ ) {
			Relevant_Beacon_Sender::send();
			$delays[] = wp_next_scheduled( Relevant_Beacon_Sender::RETRY ) ? round( ( wp_next_scheduled( Relevant_Beacon_Sender::RETRY ) - time() ) / 60 ) : 0;
			wp_clear_scheduled_hook( Relevant_Beacon_Sender::RETRY );
		}
		$this->assertEquals( array( 10, 60, 360, 0 ), $delays );
	}

	public function test_a_copy_of_the_site_makes_an_id_of_its_own() {
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send();
		$before = home_url();
		update_option( 'home', 'https://staging.example.org' );
		$this->answers = array( array( 409, array( 'code' => 'plugin_monitor_address_changed' ) ), array( 200, array( 'ok' => true ) ) );
		$this->assertTrue( Relevant_Beacon_Sender::send() );
		$this->assertCount( 3, $this->sent );
		$this->assertNotSame( $this->sent[1]['body']['site_id'], $this->last()['site_id'] );
		$this->assertNotSame( $this->sent[1]['token'], $this->sent[2]['token'] );
		$this->assertSame( $before, $this->last()['previous_url'] );
	}

	public function test_only_a_signed_https_address_is_believed() {
		$good = $this->file;
		$bad  = array(
			array( 'address' => 'https://evil.example/' ) + $good,
			array( 'issued' => 999 ) + $good,
			array( 'signature' => 'x' ) + $good,
			$this->address_file( 'http://center.example/', 100 ),
			array( 'protocol' => 1 ),
		);
		Relevant_Beacon_Hooks::look();
		foreach ( $bad as $file ) {
			$this->file = $file;
			$this->assertFalse( Relevant_Beacon_Sender::send() );
		}
		$this->assertSame( array(), $this->sent );
	}

	public function test_the_centre_may_move_but_not_back() {
		$this->assertSame( 'https://center.example/wp-json/plugin-monitor/v1/', Relevant_Beacon_Address::get() );
		$old        = $this->file;
		$this->file = $this->address_file( 'https://new.example/', 200 );
		$this->assertStringContainsString( 'center.example', Relevant_Beacon_Address::get(), 'read once a day' );
		Relevant_Beacon_Address::expire();
		$this->assertSame( 'https://new.example/', Relevant_Beacon_Address::get() );
		foreach ( array( $old, null ) as $file ) {
			$this->file = $file;
			Relevant_Beacon_Address::expire();
			$this->assertSame( 'https://new.example/', Relevant_Beacon_Address::get() );
		}
	}

	public function test_access_is_counted_per_role() {
		self::factory()->user->create_many( 3, array( 'role' => 'editor' ) );
		$this->assertSame( array( 'administrator' ), array_keys( Relevant_Beacon_Access::count( Success_Screens_Roles::ACCESS ) ) );
		update_option( Success_Screens_Roles::OPTION, array( 'editor' ) );
		$this->assertSame( 3, Relevant_Beacon_Access::count( Success_Screens_Roles::ACCESS )['editor'] );
	}

	public function test_names_an_earlier_beacon_wrote_down_stay_here() {
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_State::add_event( array( 'id' => wp_generate_uuid4(), 'type' => 'updated', 'plugin' => self::SLUG, 'user' => 'ola' ) );
		Relevant_Beacon_Sender::send();
		$this->assertSame( 'updated', $this->last()['events'][0]['type'] );
		$this->assertArrayNotHasKey( 'user', $this->last()['events'][0] );
		$this->assertSame( array(), Relevant_Beacon_State::queue() );
	}

	public function test_the_switch_that_was_no_longer_counts() {
		update_option( 'relevant_beacon_enabled', '0' );
		Relevant_Beacon_Setting::init();
		$this->assertFalse( get_option( 'relevant_beacon_enabled' ) );
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		$this->assertCount( 1, $this->sent );
	}

	public function test_a_plugin_with_the_first_beacon_can_still_call_it() {
		// What Success Screens 1.1.0 does on its settings page.
		Relevant_Beacon_Setting::register( 'group' );
		$this->assertSame( '', get_echo( array( 'Relevant_Beacon_Setting', 'render' ) ) );
	}

	public function test_an_overdue_signal_does_not_wait_for_wp_cron() {
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		wp_schedule_single_event( time() - 60, Relevant_Beacon_Sender::RETRY );
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		$this->assertCount( 1, $this->sent, 'WP-Cron has its chance first' );
		foreach ( array( Relevant_Beacon_Sender::RETRY, Relevant_Beacon_Sender::DAILY ) as $i => $hook ) {
			wp_clear_scheduled_hook( $hook );
			wp_schedule_event( time() - 3600, 'daily', $hook );
			Relevant_Beacon_Hooks::look();
			Relevant_Beacon_Sender::send_if_due();
			Relevant_Beacon_Hooks::look();
			Relevant_Beacon_Sender::send_if_due();
			$this->assertCount( $i + 2, $this->sent, 'once' );
		}
		$this->assertGreaterThan( time(), wp_next_scheduled( Relevant_Beacon_Sender::DAILY ) );
	}

	public function test_without_a_key_it_does_nothing() {
		$this->configure( '' );
		do_action( 'activated_plugin', $this->basename(), false );
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send_if_due();
		$this->assertSame( array( array(), array() ), array( $this->sent, Relevant_Beacon_State::plugins() ) );
		$this->assertFalse( wp_next_scheduled( Relevant_Beacon_Sender::DAILY ) );
	}

	public function test_uninstall_tells_the_centre_and_leaves_nothing() {
		global $wpdb;
		$this->log_in();
		Relevant_Beacon_Hooks::look();
		Relevant_Beacon_Sender::send();
		// Deleted once deactivated: the plugin itself is not running then.
		$running = new ReflectionProperty( 'Relevant_Beacon_Loader', 'plugins' );
		$running->setAccessible( true );
		$before = $running->getValue();
		$running->setValue( null, array() );
		Relevant_Beacon_Loader::uninstall( self::SLUG );
		$running->setValue( null, $before );
		$this->assertSame( array( 'deleted', 'deleted', 'administrator' ), array( $this->last()['plugins'][0]['status'], $this->last()['events'][0]['type'], $this->last()['events'][0]['role'] ) );
		$this->assertSame( array(), $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'relevant\\_beacon%'" ) );
		$this->assertFalse( wp_next_scheduled( Relevant_Beacon_Sender::DAILY ) );
	}

	public function test_the_settings_page_has_no_switch() {
		$this->log_in();
		$this->assertStringNotContainsString( 'relevant_beacon', get_echo( array( 'Success_Screens_Roles_Page', 'render' ) ) );
	}

	public function test_the_code_is_in_small_pieces() {
		foreach ( glob( SUCCESS_SCREENS_DIR . 'beacon/*.php' ) as $file ) {
			$this->assertLessThanOrEqual( 400, count( file( $file ) ), $file );
		}
	}
}
