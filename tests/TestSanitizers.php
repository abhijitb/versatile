<?php
/**
 * Tests for the Customizer sanitizers.
 *
 * @package Versatile
 */

use PHPUnit\Framework\TestCase;

/**
 * Sanitizer tests.
 */
class TestSanitizers extends TestCase {

	/**
	 * Reset stub state before each test.
	 */
	protected function setUp(): void {
		wptest_reset();
	}

	/**
	 * The checkbox whitelist accepts true, 1, '1', 'true' and 'on'.
	 */
	public function testCheckboxAcceptsTruthyVariants() {
		foreach ( array( true, 1, '1', 'true', 'on' ) as $value ) {
			$this->assertTrue( versatile_sanitize_checkbox( $value ) );
		}
	}

	/**
	 * Anything outside the whitelist is rejected.
	 */
	public function testCheckboxRejectsOtherValues() {
		foreach ( array( false, 0, '0', 'off', 'yes', '', null, array() ) as $value ) {
			$this->assertFalse( versatile_sanitize_checkbox( $value ) );
		}
	}

	/**
	 * Only 'system' bypasses the Google default.
	 */
	public function testFontsSourceAllowsSystemAndFallsBackToGoogle() {
		$this->assertSame( 'system', versatile_sanitize_fonts_source( 'system' ) );
		$this->assertSame( 'google', versatile_sanitize_fonts_source( 'google' ) );
		$this->assertSame( 'google', versatile_sanitize_fonts_source( 'weird' ) );
		$this->assertSame( 'google', versatile_sanitize_fonts_source( '' ) );
	}

	/**
	 * Every registered scheme key passes validation.
	 */
	public function testColorSchemeAcceptsEveryRegisteredKey() {
		foreach ( array_keys( versatile_get_color_schemes() ) as $key ) {
			$this->assertSame( $key, versatile_sanitize_color_scheme( $key ) );
		}
	}

	/**
	 * Unknown scheme values fall back to Versatile Teal.
	 */
	public function testColorSchemeRejectsUnknownValues() {
		foreach ( array( 'nope', '', 'ocean', 123 ) as $value ) {
			$this->assertSame( 'versatile_teal', versatile_sanitize_color_scheme( $value ) );
		}
	}
}
