<?php
/**
 * Countries in a sentence: which take "the".
 *
 * @package SugarCommerce\Geo
 */

declare( strict_types=1 );

namespace SugarCommerce\Geo\Tests;

use SugarCommerce\Geo\Countries;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * "In the United Kingdom", "in France".
 */
final class SentencesTest extends TestCase {

	/**
	 * Which countries English says with "the", and how the name reads.
	 *
	 * @param string $code     A code, any case.
	 * @param bool   $the      Whether it takes "the".
	 * @param string $sentence The name in a sentence.
	 */
	#[DataProvider( 'countries' )]
	public function test_name_in_a_sentence( string $code, bool $the, string $sentence ): void {
		$this->assertSame( $the, Countries::takes_the( $code ) );
		$this->assertSame( $sentence, Countries::name_in_sentence( $code ) );
	}

	/**
	 * @return array<string, array{0: string, 1: bool, 2: string}>
	 */
	public static function countries(): array {
		return [
			'United Kingdom'  => [ 'GB', true, 'the United Kingdom' ],
			'lower case code' => [ ' gb ', true, 'the United Kingdom' ],
			'United States'   => [ 'US', true, 'the United States' ],
			'Netherlands'     => [ 'NL', true, 'the Netherlands' ],
			'Philippines'     => [ 'PH', true, 'the Philippines' ],
			'Isle of Man'     => [ 'IM', true, 'the Isle of Man' ],
			'France'          => [ 'FR', false, 'France' ],
			'Ireland'         => [ 'IE', false, 'Ireland' ],
			'Sudan'           => [ 'SD', false, 'Sudan' ],
			'unknown code'    => [ 'ZZ', false, 'ZZ' ],
			'empty'           => [ '', false, '' ],
		];
	}

	/**
	 * Every country on the list is a country, so a typo in a code cannot
	 * hide there.
	 */
	public function test_every_country_that_takes_the_exists(): void {
		$listed = ( new \ReflectionClassConstant( Countries::class, 'TAKE_THE' ) )->getValue();

		foreach ( $listed as $code ) {
			$this->assertTrue( Countries::exists( $code ), "{$code} is not a country." );
		}
	}
}
