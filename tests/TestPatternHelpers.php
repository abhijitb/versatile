<?php
/**
 * Tests for the block pattern link helpers.
 *
 * @package Versatile
 */

use PHPUnit\Framework\TestCase;

/**
 * Pattern helper tests.
 */
class TestPatternHelpers extends TestCase {

	/**
	 * Reset stub state before each test.
	 */
	protected function setUp(): void {
		wptest_reset();
	}

	/**
	 * Without a contact page, the CTA falls back to the front page.
	 */
	public function testCtaUrlFallsBackToHome() {
		$this->assertSame( 'http://example.test/', versatile_pattern_cta_url() );
	}

	/**
	 * A page with the `contact` slug supplies the CTA target.
	 */
	public function testCtaUrlUsesContactPage() {
		wptest( 'page_by_path', new WP_Post() );
		$this->assertSame( 'http://example.test/contact/', versatile_pattern_cta_url() );
	}

	/**
	 * Without a posts page, the blog index falls back to the front page.
	 */
	public function testPostsUrlFallsBackToHome() {
		$this->assertSame( 'http://example.test/', versatile_pattern_posts_url() );
	}

	/**
	 * A configured page_for_posts supplies the blog index target.
	 */
	public function testPostsUrlUsesPostsPage() {
		wptest( 'options', array( 'page_for_posts' => 7 ) );
		wptest( 'permalinks', array( 7 => 'http://example.test/blog/' ) );
		$this->assertSame( 'http://example.test/blog/', versatile_pattern_posts_url() );
	}
}
