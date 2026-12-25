<?php
/**
 * Tests for versatile_is_commerce_flow_page().
 *
 * @package Versatile
 */

use PHPUnit\Framework\TestCase;

/**
 * Commerce flow detection tests.
 */
class TestCommerceFlow extends TestCase {

	/**
	 * Reset stub state before each test.
	 */
	protected function setUp(): void {
		wptest_reset();
	}

	/**
	 * Define a stand-in WooCommerce class so class_exists() passes.
	 */
	private function enableWooCommerce() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			eval( 'class WooCommerce {}' ); // phpcs:ignore Squiz.PHP.Eval
		}
	}

	/**
	 * Without WooCommerce the flow check always short-circuits to false.
	 *
	 * @runInSeparateProcess
	 */
	public function testFalseWhenWooCommerceMissing() {
		wptest( 'is_cart', true ); // Even on a cart page.
		$this->assertFalse( versatile_is_commerce_flow_page() );
	}

	/**
	 * With WooCommerce but on a regular page, the result is false.
	 */
	public function testFalseOnNonCommercePages() {
		$this->enableWooCommerce();
		$this->assertFalse( versatile_is_commerce_flow_page() );
	}

	/**
	 * Cart, checkout and account pages each count as purchase-flow pages.
	 */
	public function testTrueOnCartCheckoutAndAccount() {
		$this->enableWooCommerce();

		wptest( 'is_cart', true );
		$this->assertTrue( versatile_is_commerce_flow_page() );

		wptest( 'is_cart', false );
		wptest( 'is_checkout', true );
		$this->assertTrue( versatile_is_commerce_flow_page() );

		wptest( 'is_checkout', false );
		wptest( 'is_account_page', true );
		$this->assertTrue( versatile_is_commerce_flow_page() );
	}

	/**
	 * The versatile_is_commerce_flow_page filter overrides the detection.
	 */
	public function testFilterOverridesResult() {
		$this->enableWooCommerce();
		wptest(
			'filters',
			array(
				'versatile_is_commerce_flow_page' => static function () {
					return true;
				},
			)
		);
		$this->assertTrue( versatile_is_commerce_flow_page() );
	}
}
