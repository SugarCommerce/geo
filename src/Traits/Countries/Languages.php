<?php
/**
 * SugarCommerce Geo
 *
 * Countries' names in the languages people read them in. The names come from
 * PHP's intl extension, which knows them in every one of its locales; the
 * English ones are this library's own.
 *
 * @package     SugarCommerce\Geo
 * @copyright   Copyright (c) 2026, ArrayPress Limited
 * @license     GPL-3.0-or-later
 * @author      David Sherlock
 */

declare( strict_types=1 );

namespace SugarCommerce\Geo\Traits\Countries;

use Collator;
use Locale;

/**
 * Languages trait
 *
 * Every country as a reader of a language knows it, in the order they look
 * one up. Reads Countries' own countries().
 *
 * @since 1.0.0
 */
trait Languages {

	/**
	 * Every country by locale, once asked for.
	 *
	 * @var array<string, array<string, string>>
	 * @since 1.0.0
	 */
	private static array $languages = [];

	/**
	 * Every country's name in a language, in that language's order.
	 *
	 * For a dropdown somebody chooses from: `DE` is Deutschland in `de_DE`,
	 * and beside Dänemark. The English names in `all()`, in their order, for
	 * an English locale, and where PHP has no intl extension or it does not
	 * know the language.
	 *
	 * @param string $locale A locale as WordPress or PHP writes it: `de_DE`.
	 *
	 * @return array<string, string> Code => name.
	 * @since 1.0.0
	 */
	public static function all_in( string $locale ): array {
		$english = self::countries();

		if ( '' === $locale || preg_match( '/^en(?:[_-]|$)/i', $locale ) || ! class_exists( Locale::class ) || ! class_exists( Collator::class ) ) {
			return $english;
		}

		return self::$languages[ $locale ] ??= self::translated( $locale, $english );
	}

	/**
	 * The names, asked of intl.
	 *
	 * @param string                $locale  The locale.
	 * @param array<string, string> $english The English names.
	 *
	 * @return array<string, string>
	 * @since 1.0.0
	 */
	private static function translated( string $locale, array $english ): array {
		$names = [];

		foreach ( $english as $code => $name ) {
			$said = (string) Locale::getDisplayRegion( '-' . $code, $locale );

			// What it has no name for it answers with the code.
			$names[ $code ] = '' === $said || $code === $said ? $name : $said;
		}

		// A language it does not know is answered in whatever PHP's own
		// default is, which is English or as good as.
		$collator = Collator::create( $locale );

		if ( $collator instanceof Collator ) {
			uasort( $names, static fn( string $a, string $b ): int => (int) $collator->compare( $a, $b ) );
		}

		return $names;
	}
}
