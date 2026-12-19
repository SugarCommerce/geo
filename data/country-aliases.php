<?php
/**
 * SugarCommerce Geo
 *
 * What people write for a country instead of the name in countries.php, by
 * country code: short forms ("UK", "USA"), older and official names ("Burma",
 * "Russian Federation", "Korea, Republic of", as ISO 3166 and other systems'
 * exports spell them), the country's own name for itself ("Deutschland",
 * "España"), and the misspellings that turn up in address forms
 * ("Phillipines", "Columbia").
 *
 * Each alias is written as Countries compares names: lower case, without
 * accents or full stops, hyphens as spaces, "and" for "&", "saint" for "St",
 * and no leading "the". So "U.S.A.", "The Netherlands", "Côte d’Ivoire" and
 * "St Lucia" need no line here: they are the same as "usa", "netherlands",
 * "cote d'ivoire" and the name in countries.php. A name already in
 * countries.php needs no alias either, and none may name another country
 * (tests/CountriesTest.php checks both).
 *
 * Left out on purpose: names that point at two countries ("Korea", "Congo",
 * "Virgin Islands", "Saint Martin"), so neither is guessed.
 *
 * Read by Countries, once a request.
 *
 * @package     SugarCommerce\Geo
 * @copyright   Copyright (c) 2026, ArrayPress Limited
 * @license     GPL-3.0-or-later
 * @author      David Sherlock
 */

declare( strict_types=1 );

return [
	// The United Kingdom. Its four nations are not countries in ISO 3166-1,
	// and people write them constantly.
	'GB' => [
		'uk',
		'great britain',
		'britain',
		'england',
		'scotland',
		'wales',
		'northern ireland',
		'united kingdom of great britain and northern ireland',
		'united kingdom (uk)',
		'great britian',
		'britian',
		'untied kingdom',
	],
	'US' => [
		'usa',
		'america',
		'united states of america',
		'united states (us)',
		'united state',
		'untied states',
	],

	// Europe.
	'AT' => [ 'osterreich' ],
	'BA' => [ 'bosnia', 'bosnia herzegovina' ],
	'BE' => [ 'belgique', 'belgie' ],
	'BY' => [ 'belorussia', 'byelorussia' ],
	'CH' => [ 'schweiz', 'suisse', 'svizzera' ],
	'CZ' => [ 'czechia', 'czech', 'cesko', 'ceska republika' ],
	'DE' => [ 'deutschland' ],
	'DK' => [ 'danmark' ],
	'ES' => [ 'espana' ],
	'FI' => [ 'suomi' ],
	'FO' => [ 'faroes', 'faeroe islands' ],
	'GR' => [ 'hellas', 'ellada' ],
	'HR' => [ 'hrvatska' ],
	'HU' => [ 'magyarorszag' ],
	'IE' => [ 'eire', 'republic of ireland' ],
	'IT' => [ 'italia' ],
	'LI' => [ 'lichtenstein' ],
	'LU' => [ 'luxemburg' ],
	'MD' => [ 'moldavia', 'republic of moldova', 'moldova, republic of' ],
	'MK' => [ 'macedonia', 'republic of north macedonia', 'macedonia, the former yugoslav republic of' ],
	'NL' => [ 'holland', 'netherland', 'nederland' ],
	'NO' => [ 'norge' ],
	'PL' => [ 'polska' ],
	'RU' => [ 'russian federation' ],
	'SE' => [ 'sverige' ],
	'SK' => [ 'slovak republic' ],
	'TR' => [ 'turkiye' ],
	'VA' => [ 'vatican city', 'vatican city state', 'holy see' ],

	// Asia and the Middle East.
	'AE' => [ 'uae', 'emirates' ],
	'BN' => [ 'brunei darussalam' ],
	'CN' => [ 'prc', "people's republic of china", 'mainland china' ],
	'HK' => [ 'hong kong sar' ],
	'IL' => [ 'isreal' ],
	'IR' => [ 'iran, islamic republic of', 'islamic republic of iran' ],
	'KG' => [ 'kyrgyz republic', 'kirgizstan', 'kyrgystan' ],
	'KP' => [ 'dprk', "democratic people's republic of korea", "korea, democratic people's republic of", 'korea (north)' ],
	'KR' => [ 'republic of korea', 'korea, republic of', 'korea (south)' ],
	'KZ' => [ 'kazakstan' ],
	'LA' => [ 'lao', 'lao pdr', "lao people's democratic republic" ],
	'MM' => [ 'burma', 'myanmar (burma)' ],
	'MO' => [ 'macau', 'macao sar', 'macau sar' ],
	'PH' => [ 'phillipines', 'philipines', 'phillippines' ],
	'PS' => [ 'palestine', 'state of palestine', 'palestine, state of', 'palestinian territories', 'occupied palestinian territory' ],
	'SA' => [ 'ksa' ],
	'SY' => [ 'syrian arab republic' ],
	'TL' => [ 'east timor' ],
	'TW' => [ 'taiwan, province of china' ],
	'VN' => [ 'viet nam' ],

	// Africa.
	'CD' => [ 'drc', 'dr congo', 'democratic republic of the congo', 'congo, the democratic republic of the', 'congo, democratic republic of the', 'congo kinshasa' ],
	'CG' => [ 'republic of the congo', 'congo, republic of the', 'congo brazzaville' ],
	'CI' => [ "cote d'ivoire" ],
	'CV' => [ 'cabo verde' ],
	'MA' => [ 'morroco', 'morrocco' ],
	'SH' => [ 'saint helena, ascension and tristan da cunha' ],
	'SZ' => [ 'swaziland' ],
	'TZ' => [ 'united republic of tanzania', 'tanzania, united republic of' ],
	'ZA' => [ 'rsa' ],

	// The Americas.
	'BO' => [ 'plurinational state of bolivia', 'bolivia, plurinational state of' ],
	'BQ' => [ 'bonaire', 'caribbean netherlands' ],
	'BR' => [ 'brasil' ],
	'CO' => [ 'columbia' ],
	'FK' => [ 'falklands', 'falkland islands (malvinas)' ],
	'SX' => [ 'sint maarten' ],
	'VE' => [ 'venezuala', 'venezuela, bolivarian republic of' ],
	'VG' => [ 'british virgin islands' ],
	'VI' => [ 'us virgin islands', 'united states virgin islands' ],

	// Oceania and the rest.
	'FM' => [ 'federated states of micronesia', 'micronesia, federated states of' ],
	'GS' => [ 'south georgia and the south sandwich islands' ],
	'PN' => [ 'pitcairn islands' ],
];
