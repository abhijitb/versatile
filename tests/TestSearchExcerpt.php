<?php
/**
 * Tests for versatile_search_excerpt().
 *
 * @package Versatile
 */

use PHPUnit\Framework\TestCase;

/**
 * Search excerpt tests.
 */
class TestSearchExcerpt extends TestCase {

	/**
	 * Reset stub state before each test.
	 */
	protected function setUp(): void {
		wptest_reset();
	}

	/**
	 * An existing excerpt is used and stripped of tags.
	 */
	public function testUsesExcerptWhenAvailable() {
		wptest( 'has_excerpt', true );
		wptest( 'excerpt', 'Hello <b>world</b> from the theme' );
		$this->assertSame( 'Hello world from the theme', versatile_search_excerpt( 10 ) );
	}

	/**
	 * Without an excerpt, the content is used instead.
	 */
	public function testFallsBackToContent() {
		wptest( 'content', '<p>Body content without excerpt</p>' );
		$this->assertSame( 'Body content without excerpt', versatile_search_excerpt( 10 ) );
	}

	/**
	 * Long excerpts are trimmed to the word limit with an ellipsis.
	 */
	public function testTrimsToWordCountWithEllipsis() {
		wptest( 'has_excerpt', true );
		wptest( 'excerpt', 'one two three four five six' );
		$this->assertSame( 'one two three…', versatile_search_excerpt( 3 ) );
	}

	/**
	 * Search terms are wrapped in <mark> tags.
	 */
	public function testHighlightsSearchTerms() {
		wptest( 'has_excerpt', true );
		wptest( 'excerpt', 'Hello from the theme' );
		wptest( 'search_query', 'theme' );
		$this->assertSame( 'Hello from the <mark>theme</mark>', versatile_search_excerpt( 10 ) );
	}

	/**
	 * Single-character terms are ignored.
	 */
	public function testIgnoresSingleCharacterTerms() {
		wptest( 'has_excerpt', true );
		wptest( 'excerpt', 'a theme by the sea' );
		wptest( 'search_query', 'a theme' );
		$this->assertSame( 'a <mark>theme</mark> by the sea', versatile_search_excerpt( 10 ) );
	}

	/**
	 * A term that collides with an HTML entity does not split it.
	 */
	public function testDoesNotSplitHtmlEntities() {
		wptest( 'has_excerpt', true );
		wptest( 'excerpt', 'Tom & Jerry' );
		wptest( 'search_query', 'amp' );
		$this->assertSame( 'Tom &amp; Jerry', versatile_search_excerpt( 10 ) );
	}
}
