<?php
/**
 * Country names in other languages.
 *
 * @package SugarCommerce\Geo
 */

declare( strict_types=1 );

namespace SugarCommerce\Geo\Tests;

use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\TestCase;
use SugarCommerce\Geo\Countries;

/**
 * Every country as a reader of a language knows it, in the order they look
 * one up.
 */
final class LanguagesTest extends TestCase {

	#[RequiresPhpExtension( 'intl' )]
	public function test_the_names_are_the_languages_own_and_in_its_order(): void {
		$german = Countries::all_in( 'de_DE' );

		$this->assertSame( 'Deutschland', $german['DE'] );
		$this->assertSame( 'Vereinigtes Königreich', $german['GB'] );
		$this->assertSame( 'ドイツ', Countries::all_in( 'ja' )['DE'] );
		$this->assertCount( count( Countries::all() ), $german );
	}

	#[RequiresPhpExtension( 'intl' )]
	public function test_an_accented_name_is_where_it_is_looked_for(): void {
		$codes = array_keys( Countries::all_in( 'de_DE_formal' ) );

		$this->assertLessThan( array_search( 'PK', $codes, true ), array_search( 'AT', $codes, true ), 'Österreich comes before Pakistan.' );
		$this->assertGreaterThan( array_search( 'OM', $codes, true ), array_search( 'AT', $codes, true ), 'And after Oman.' );
	}

	public function test_english_is_this_librarys_own(): void {
		foreach ( [ '', 'en', 'en_US', 'en_GB', 'en-AU' ] as $locale ) {
			$this->assertSame( Countries::all(), Countries::all_in( $locale ) );
		}
	}

	public function test_every_country_has_a_name_in_a_language_nobody_knows(): void {
		$names = Countries::all_in( 'qq_QQ' );

		$this->assertSame( [], array_diff_key( Countries::all(), $names ) );
		$this->assertNotContains( '', $names );
		$this->assertNotSame( 'GB', $names['GB'] );
	}
}
