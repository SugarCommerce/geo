<?php
/**
 * SugarCommerce Geo
 *
 * Countries said in an English sentence: "in the United Kingdom", "in France".
 *
 * @package     SugarCommerce\Geo
 * @copyright   Copyright (c) 2026, ArrayPress Limited
 * @license     GPL-3.0-or-later
 * @author      David Sherlock
 */

declare( strict_types=1 );

namespace SugarCommerce\Geo\Traits\Countries;

/**
 * Sentences trait
 *
 * Which countries English says with "the", and the name with it where it
 * goes. English only: other languages put articles in their own places --
 * German says "in der Schweiz" and "in Frankreich", French "au Royaume-Uni"
 * and "en France" -- so a translated sentence uses takes_the() to pick
 * between two strings its translators can word as they need, and never
 * glues an English "the" onto a translated name.
 *
 * Reads Countries' own normalize() and get_name().
 *
 * @since 1.1.0
 */
trait Sentences {

	/**
	 * Countries whose English name is said with "the" in a sentence.
	 *
	 * Plural names, island groups, and names built on a common noun
	 * ("Kingdom", "Republic", "Territory"). The names are this library's,
	 * so "Congo (Brazzaville)" is here for "the Congo" and Sudan, which
	 * dropped its "the", is not.
	 */
	private const array TAKE_THE = [
		'AE', // United Arab Emirates.
		'AX', // Åland Islands.
		'BS', // Bahamas.
		'CC', // Cocos (Keeling) Islands.
		'CD', // Congo (Kinshasa).
		'CF', // Central African Republic.
		'CG', // Congo (Brazzaville).
		'CK', // Cook Islands.
		'CZ', // Czech Republic.
		'DO', // Dominican Republic.
		'FK', // Falkland Islands.
		'FO', // Faroe Islands.
		'GB', // United Kingdom.
		'GM', // Gambia.
		'GS', // South Georgia/Sandwich Islands.
		'HM', // Heard Island and McDonald Islands.
		'IM', // Isle of Man.
		'IO', // British Indian Ocean Territory.
		'KM', // Comoros.
		'KY', // Cayman Islands.
		'MH', // Marshall Islands.
		'MP', // Northern Mariana Islands.
		'MV', // Maldives.
		'NL', // Netherlands.
		'PH', // Philippines.
		'PS', // Palestinian Territory.
		'SB', // Solomon Islands.
		'SC', // Seychelles.
		'TC', // Turks and Caicos Islands.
		'TF', // French Southern Territories.
		'UM', // United States Minor Outlying Islands.
		'US', // United States.
		'VA', // Vatican.
		'VG', // Virgin Islands (British).
		'VI', // Virgin Islands (US).
	];

	/**
	 * Whether a country's English name is said with "the": "in the
	 * Netherlands", not "in Netherlands".
	 *
	 * For a translated sentence, choose between two strings with it, so
	 * each language words both its own way:
	 *
	 *     Countries::takes_the( $code )
	 *         ? sprintf( _x( 'in the %s', 'country', 'myplugin' ), $name )
	 *         : sprintf( _x( 'in %s', 'country', 'myplugin' ), $name );
	 *
	 * @param string $code Country code, in either case.
	 *
	 * @return bool False for a code that is not a country.
	 * @since 1.1.0
	 */
	public static function takes_the( string $code ): bool {
		return in_array( self::normalize( $code ), self::TAKE_THE, true );
	}

	/**
	 * A country's English name as said in the middle of a sentence: "the
	 * United Kingdom", "France".
	 *
	 * For English text built from this library's English names -- a log
	 * line, an email to the owner. Lower-case "the", so it reads after
	 * "in" or "from"; capitalise it yourself at the start of a sentence.
	 * Translated text should use takes_the() instead (see there).
	 *
	 * @param string $code Country code, in either case.
	 *
	 * @return string The name, with "the" where English says it; the code
	 *                as given when it is not a country, as get_name() does.
	 * @since 1.1.0
	 */
	public static function name_in_sentence( string $code ): string {
		$name = self::get_name( $code );

		return self::takes_the( $code ) ? 'the ' . $name : $name;
	}
}
