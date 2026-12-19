<?php
/** Updates from GitHub releases: one file of the latest release, never GitHub's API. */

class Test_Success_Screens_Updates extends WP_UnitTestCase {

	const FACTORY = 'YahnisElsts\PluginUpdateChecker\v5\PucFactory';

	public function tear_down() {
		set_current_screen( 'front' );
		parent::tear_down();
	}

	public function test_a_working_copy_gets_no_update_checker() {
		if ( class_exists( self::FACTORY, false ) ) {
			$this->markTestSkipped( 'The update checker was loaded before this test.' );
		}
		set_current_screen( 'dashboard' );
		add_filter( 'success_screens_is_working_copy', '__return_true' );

		Success_Screens_Updates::start();

		$this->assertFalse( class_exists( self::FACTORY, false ) );
	}

	public function test_an_installed_copy_reads_the_file_of_the_latest_release() {
		$asked = array();
		$file  = array( 'version' => '99.0.0' ) + $this->update_json();
		add_filter(
			'pre_http_request',
			function ( $response, $args, $url ) use ( &$asked, $file ) {
				$asked[] = $url;
				return array( 'response' => array( 'code' => 200, 'message' => 'OK' ), 'body' => wp_json_encode( $file ), 'headers' => array(), 'cookies' => array(), 'filename' => null );
			},
			10,
			3
		);
		set_current_screen( 'dashboard' );
		add_filter( 'success_screens_is_working_copy', '__return_false' );

		Success_Screens_Updates::start();

		$info = apply_filters( 'plugins_api', false, 'plugin_information', (object) array( 'slug' => 'success-screens' ) );
		$this->assertSame( array( 'https://github.com/Andrusi4ka/success-screens/releases/latest/download/update.json' ), $asked, 'not the API, and nothing about the site' );
		$this->assertSame( array( 'Success Screens for WPForms', '99.0.0', $file['download_url'] ), array( $info->name, $info->version, $info->download_link ) );
	}

	public function test_the_file_tells_what_wordpress_needs() {
		$file = $this->update_json();
		$this->assertSame( array( 'Success Screens for WPForms', SUCCESS_SCREENS_VERSION, 'Relevant AS' ), array( $file['name'], $file['version'], $file['author'] ) );
		$this->assertSame( 'https://github.com/Andrusi4ka/success-screens/releases/download/v' . SUCCESS_SCREENS_VERSION . '/success-screens.zip', $file['download_url'] );
		$readme = get_file_data( SUCCESS_SCREENS_DIR . 'readme.txt', array( 'requires' => 'Requires at least', 'tested' => 'Tested up to', 'requires_php' => 'Requires PHP' ) );
		$this->assertSame( $readme, array_intersect_key( $file, $readme ) );
		$this->assertStringContainsString( SUCCESS_SCREENS_VERSION, $file['sections']['changelog'] );
		$this->assertNotEmpty( $file['sections']['description'] );
	}

	/**
	 * @return array update.json as release.yml makes it.
	 */
	private function update_json() {
		ob_start();
		include SUCCESS_SCREENS_DIR . '.github/update-json.php';
		return json_decode( ob_get_clean(), true );
	}
}
