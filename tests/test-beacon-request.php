<?php
/** What the centre may ask of the beacon, and the update it can start. */

class Test_Relevant_Beacon_Request extends WP_UnitTestCase {

	const FOLDER = 'beacon-fixture';

	/** @var string */
	private $keys;

	/** @var array[] Signals the centre got. */
	private $sent = array();

	/** @var string The version in the release on GitHub, '' for none. */
	private $release = '1.1.0';

	/** @var string The folder in the release's zip. */
	private $zip_folder = self::FOLDER;

	/** @var string More header lines of the release. */
	private $header = '';

	/** @var string A version the site breaks with. */
	private $breaks_with = '';

	/** @var array The plugins running before the test. */
	private $running;

	/** @var int The last time used: each request a later one. */
	private static $time = 0;

	public function set_up() {
		parent::set_up();
		$this->keys = sodium_crypto_sign_keypair();
		Relevant_Beacon_Loader::boot();
		if ( ! has_action( 'upgrader_process_complete', array( 'Relevant_Beacon_Hooks', 'upgraded' ) ) ) {
			Relevant_Beacon_Sender::init();
			Relevant_Beacon_Hooks::init();
			Relevant_Beacon_Request::init();
		}
		// WordPress's own listeners ask wordpress.org.
		remove_all_actions( 'upgrader_process_complete' );
		add_action( 'upgrader_process_complete', array( 'Relevant_Beacon_Hooks', 'upgraded' ), 10, 2 );
		Relevant_Beacon_Address::configure( array( 'address_file' => 'https://github.example/address.json', 'public_key' => base64_encode( sodium_crypto_sign_publickey( $this->keys ) ) ) );
		add_filter( 'pre_http_request', array( $this, 'http' ), 10, 3 );
		$this->running = Relevant_Beacon_Loader::plugins();
		$this->write( WP_PLUGIN_DIR . '/' . self::FOLDER, '1.0.0' );
		Relevant_Beacon_Loader::plugin( self::FOLDER, $this->file(), 'Fixture', 'edit_pages', 'Owner/fixture' );
		global $wp_rest_server;
		$wp_rest_server = null;
	}

	public function tear_down() {
		$plugins = new ReflectionProperty( 'Relevant_Beacon_Loader', 'plugins' );
		$plugins->setAccessible( true );
		$plugins->setValue( null, $this->running );
		$this->remove( WP_PLUGIN_DIR . '/' . self::FOLDER );
		parent::tear_down();
	}

	private function file() {
		return WP_PLUGIN_DIR . '/' . self::FOLDER . '/' . self::FOLDER . '.php';
	}

	private function write( $dir, $version, $header = '' ) {
		wp_mkdir_p( $dir );
		file_put_contents( $dir . '/' . self::FOLDER . '.php', "<?php\n/*\n * Plugin Name: Fixture\n * Version: {$version}\n{$header} */\n" );
	}

	private function remove( $path ) {
		if ( is_dir( $path ) ) {
			array_map( array( $this, 'remove' ), glob( $path . '/{,.}[!.]*', GLOB_BRACE ) );
			rmdir( $path );
		} elseif ( file_exists( $path ) ) {
			unlink( $path );
		}
	}

	public function http( $response, $args, $url ) {
		if ( 'https://github.example/address.json' === $url ) {
			$address = 'https://center.example/';
			$sign    = base64_encode( sodium_crypto_sign_detached( "plugin-monitor\naddress\n1\n{$address}\n5", sodium_crypto_sign_secretkey( $this->keys ) ) );
			return $this->response( 200, wp_json_encode( array( 'protocol' => 1, 'address' => $address, 'issued' => 5, 'signature' => $sign ) ) );
		}
		if ( 'https://center.example/signal' === $url ) {
			$this->sent[] = json_decode( $args['body'], true );
			return $this->response( 200, '{"ok":true}' );
		}
		if ( 'https://github.com/Owner/fixture/releases/latest/download/beacon-fixture.zip' === $url ) {
			$this->assertSame( 'Relevant-Beacon', $args['user-agent'] );
			return $this->release ? $this->download( $args['filename'] ) : $this->response( 404, '' );
		}
		if ( false !== strpos( $url, 'relevant-beacon-check' ) ) {
			return $this->response( $this->breaks_with && Relevant_Beacon_Hooks::version( $this->file() ) === $this->breaks_with ? 500 : 200, '' );
		}
		return new WP_Error( 'http', 'not expected: ' . $url );
	}

	private function response( $status, $body, $file = null ) {
		return array( 'response' => array( 'code' => $status, 'message' => '' ), 'body' => $body, 'headers' => array(), 'cookies' => array(), 'filename' => $file );
	}

	private function download( $file ) {
		$zip = new ZipArchive();
		$zip->open( $file, ZipArchive::CREATE | ZipArchive::OVERWRITE );
		$zip->addFromString( $this->zip_folder . '/' . self::FOLDER . '.php', "<?php\n/*\n * Plugin Name: Fixture\n * Version: {$this->release}\n{$this->header} */\n" );
		$zip->close();
		return $this->response( 200, '', $file );
	}

	private function request( $change = array(), $purpose = 'report', $sign_as = null ) {
		self::$time = max( self::$time + 1, (int) ( microtime( true ) * 1000 ) );
		$data       = $change + array( 'site_id' => Relevant_Beacon_Identity::get()['site_id'], 'plugin' => 'update' === $purpose ? self::FOLDER : '', 'by' => 'ole', 'time' => self::$time );
		$message    = "plugin-monitor\n" . ( $sign_as ? $sign_as : $purpose ) . "\n" . implode( "\n", array( 1, $data['site_id'], $data['plugin'], $data['by'], $data['time'] ) );
		return $data + array( 'purpose' => $purpose, 'signature' => base64_encode( sodium_crypto_sign_detached( $message, sodium_crypto_sign_secretkey( $this->keys ) ) ) );
	}

	private function ask( $data ) {
		$request = new WP_REST_Request( 'POST', '/relevant-beacon/v1/ask' );
		$request->set_header( 'Content-Type', 'application/json' );
		$request->set_body( wp_json_encode( $data ) );
		return rest_get_server()->dispatch( $request );
	}

	private function update() {
		$data = $this->ask( $this->request( array(), 'update' ) )->get_data();
		return isset( $data['code'] ) ? str_replace( 'relevant_beacon_', '', $data['code'] ) : $data;
	}

	private function version() {
		clearstatcache();
		return Relevant_Beacon_Hooks::version( $this->file() );
	}

	public function test_it_reports_when_asked_once() {
		$data = $this->request();
		$this->assertSame( array( 'ok' => true ), $this->ask( $data )->get_data() );
		$this->assertCount( 1, $this->sent );
		$this->assertSame( 403, $this->ask( $data )->get_status(), 'the same again' );
		$this->assertSame( 200, $this->ask( $this->request() )->get_status() );
	}

	public function test_strangers_are_refused_all_alike() {
		$other  = $this->request( array( 'site_id' => wp_generate_uuid4() ) );
		$now    = (int) ( microtime( true ) * 1000 );
		$wrong  = array(
			'nothing'         => null,
			'no signature'    => array( 'signature' => '' ) + $this->request(),
			'another site'    => $other,
			'another purpose' => $this->request( array(), 'update', 'report' ),
			'unknown purpose' => $this->request( array(), 'delete' ),
			'changed plugin'  => array( 'plugin' => 'other' ) + $this->request( array(), 'update' ),
			'too old'         => $this->request( array( 'time' => $now - 700000 ) ),
			'from the future' => $this->request( array( 'time' => $now + 700000 ) ),
			'time as text'    => array( 'time' => (string) $now ) + $this->request(),
			'lists'           => array( 'by' => array( 'x' ) ) + $this->request(),
		);
		foreach ( $wrong as $what => $data ) {
			$answer = $this->ask( $data );
			$this->assertSame( array( 403, 'relevant_beacon_refused' ), array( $answer->get_status(), $answer->get_data()['code'] ), $what );
		}
		$this->assertSame( array(), $this->sent );
		$this->assertSame( '1.0.0', $this->version() );
	}

	public function test_switched_off_nothing_can_be_asked() {
		update_option( Relevant_Beacon_State::ENABLED, '0' );
		$this->assertSame( 403, $this->ask( $this->request( array(), 'update' ) )->get_status() );
		$this->assertSame( '1.0.0', $this->version() );
	}

	public function test_an_update_installs_the_release_and_reports_who() {
		$this->assertSame( array( 'ok' => true ), $this->update() );
		$this->assertSame( '1.1.0', $this->version() );
		$signal = end( $this->sent );
		$this->assertCount( 1, $signal['events'] );
		$event = $signal['events'][0];
		$this->assertSame( array( 'updated', '1.0.0', '1.1.0', 'ole', 'center' ), array( $event['type'], $event['from'], $event['to'], $event['user'], $event['source'] ) );
		$this->assertFileDoesNotExist( ABSPATH . '.maintenance' );
		$this->assertFalse( get_option( 'relevant_beacon_update.lock' ) );
		$this->assertTrue( Relevant_Beacon_Hooks::upgraded( null, array() ) === null );
	}

	public function test_a_folder_of_another_name_in_the_zip() {
		$this->zip_folder = 'fixture-main';
		$this->assertSame( array( 'ok' => true ), $this->update() );
		$this->assertSame( '1.1.0', $this->version() );
		$this->assertDirectoryDoesNotExist( WP_PLUGIN_DIR . '/fixture-main' );
	}

	public function test_a_version_that_breaks_the_site_is_taken_back() {
		$this->breaks_with = '1.1.0';
		$this->assertSame( 'restored', $this->update() );
		$this->assertSame( '1.0.0', $this->version() );
		$this->assertSame( array(), Relevant_Beacon_State::queue(), 'no update to report' );
	}

	public function test_what_cannot_be_updated_stays() {
		$this->release = '1.0.0';
		$this->assertSame( 'up_to_date', $this->update() );
		$this->release = '0.9.0';
		$this->assertSame( 'up_to_date', $this->update() );
		$this->release = '';
		$this->assertSame( 'download', $this->update() );
		$this->release = '1.1.0';
		$this->header  = " * Requires PHP: 99\n";
		$this->assertSame( 'incompatible', $this->update() );
		$this->header = '';
		add_filter( 'file_mod_allowed', '__return_false' );
		$this->assertSame( 'not_allowed', $this->update() );
		remove_filter( 'file_mod_allowed', '__return_false' );
		mkdir( dirname( $this->file() ) . '/.git' );
		$this->assertSame( 'working_copy', $this->update() );
		rmdir( dirname( $this->file() ) . '/.git' );
		$data = $this->ask( $this->request( array( 'plugin' => 'akismet' ), 'update' ) )->get_data();
		$this->assertSame( 'relevant_beacon_unknown_plugin', $data['code'] );
		$this->assertSame( '1.0.0', $this->version() );
	}

	public function test_a_package_of_something_else_is_refused() {
		add_filter(
			'pre_http_request',
			function ( $response, $args, $url ) {
				if ( '.zip' === substr( $url, -4 ) ) {
					$zip = new ZipArchive();
					$zip->open( $args['filename'], ZipArchive::CREATE | ZipArchive::OVERWRITE );
					$zip->addFromString( 'evil/evil.php', "<?php\n/* Plugin Name: Evil\n * Version: 9.0\n */" );
					$zip->close();
				}
				return $response;
			},
			11,
			3
		);
		$this->assertSame( 'package', $this->update() );
		$this->assertSame( '1.0.0', $this->version() );
		$this->assertDirectoryDoesNotExist( WP_PLUGIN_DIR . '/evil' );
	}
}
