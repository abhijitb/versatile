<?php
/**
 * Tests for color utilities and scheme resolution.
 *
 * @package Versatile
 */

use PHPUnit\Framework\TestCase;

/**
 * Color utility tests.
 */
class TestColorUtilities extends TestCase {

	/**
	 * Reset stub state before each test.
	 */
	protected function setUp(): void {
		wptest_reset();
	}

	/**
	 * Negative steps darken each channel.
	 */
	public function testAdjustColorBrightnessDarkens() {
		$this->assertSame( '#005850', versatile_adjust_color_brightness( '#0f766e', -30 ) );
	}

	/**
	 * Positive steps lighten each channel.
	 */
	public function testAdjustColorBrightnessLightens() {
		$this->assertSame( '#2d948c', versatile_adjust_color_brightness( '#0f766e', 30 ) );
	}

	/**
	 * Channels clamp to the 0-255 range.
	 */
	public function testAdjustColorBrightnessClamps() {
		$this->assertSame( '#000000', versatile_adjust_color_brightness( '#ffffff', -300 ) );
		$this->assertSame( '#ffffff', versatile_adjust_color_brightness( '#000000', 300 ) );
	}

	/**
	 * The leading hash is optional.
	 */
	public function testAdjustColorBrightnessAcceptsHashlessInput() {
		$this->assertSame( '#005850', versatile_adjust_color_brightness( '0f766e', -30 ) );
	}

	/**
	 * With no stored mods, the default scheme is Versatile Teal.
	 */
	public function testCurrentSchemeDefaultsToTeal() {
		$scheme = versatile_get_current_color_scheme();
		$this->assertSame( '#0f766e', $scheme['primary'] );
		$this->assertSame( '#115e59', $scheme['primary_hover'] );
		$this->assertSame( '#f2f7f6', $scheme['secondary'] );
		$this->assertSame( '#0f766e', $scheme['accent'] );
	}

	/**
	 * A stored preset key selects that preset's colors.
	 */
	public function testCurrentSchemeUsesSelectedPreset() {
		wptest( 'theme_mods', array( 'versatile_color_scheme' => 'emerald' ) );
		$this->assertSame( '#047857', versatile_get_current_color_scheme()['primary'] );
	}

	/**
	 * The custom scheme merges user colors and derives the hover shade.
	 */
	public function testCustomSchemeMergesUserColors() {
		wptest(
			'theme_mods',
			array(
				'versatile_color_scheme'    => 'custom',
				'versatile_primary_color'   => '#123456',
				'versatile_secondary_color' => '#abcdef',
			)
		);

		$scheme = versatile_get_current_color_scheme();
		$this->assertSame( '#123456', $scheme['primary'] );
		$this->assertSame( '#123456', $scheme['accent'] );
		$this->assertSame( '#abcdef', $scheme['secondary'] );
		$this->assertSame( versatile_adjust_color_brightness( '#123456', -30 ), $scheme['primary_hover'] );
	}
}
