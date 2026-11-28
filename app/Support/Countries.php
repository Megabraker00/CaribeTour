<?php

namespace App\Support;

use Collator;

/**
 * Países en español para sugerir la nacionalidad. El valor guardado es el nombre;
 * no hace falta elegir uno de la lista.
 */
final class Countries
{
    public const MAX_LENGTH = 60;

    /**
     * Código ISO 3166-1 alfa-2 => nombre en español.
     *
     * @var array<string, string>
     */
    private const NAMES = [
        'AF' => 'Afganistán',
        'AL' => 'Albania',
        'DE' => 'Alemania',
        'AD' => 'Andorra',
        'AO' => 'Angola',
        'AG' => 'Antigua y Barbuda',
        'SA' => 'Arabia Saudí',
        'DZ' => 'Argelia',
        'AR' => 'Argentina',
        'AM' => 'Armenia',
        'AU' => 'Australia',
        'AT' => 'Austria',
        'AZ' => 'Azerbaiyán',
        'BS' => 'Bahamas',
        'BH' => 'Baréin',
        'BD' => 'Bangladés',
        'BB' => 'Barbados',
        'BY' => 'Bielorrusia',
        'BE' => 'Bélgica',
        'BZ' => 'Belice',
        'BJ' => 'Benín',
        'BT' => 'Bután',
        'BO' => 'Bolivia',
        'BA' => 'Bosnia y Herzegovina',
        'BW' => 'Botsuana',
        'BR' => 'Brasil',
        'BN' => 'Brunéi',
        'BG' => 'Bulgaria',
        'BF' => 'Burkina Faso',
        'BI' => 'Burundi',
        'CV' => 'Cabo Verde',
        'KH' => 'Camboya',
        'CM' => 'Camerún',
        'CA' => 'Canadá',
        'QA' => 'Catar',
        'TD' => 'Chad',
        'CL' => 'Chile',
        'CN' => 'China',
        'CY' => 'Chipre',
        'VA' => 'Ciudad del Vaticano',
        'CO' => 'Colombia',
        'KM' => 'Comoras',
        'CG' => 'Congo',
        'KP' => 'Corea del Norte',
        'KR' => 'Corea del Sur',
        'CI' => 'Costa de Marfil',
        'CR' => 'Costa Rica',
        'HR' => 'Croacia',
        'CU' => 'Cuba',
        'DK' => 'Dinamarca',
        'DM' => 'Dominica',
        'EC' => 'Ecuador',
        'EG' => 'Egipto',
        'SV' => 'El Salvador',
        'AE' => 'Emiratos Árabes Unidos',
        'ER' => 'Eritrea',
        'SK' => 'Eslovaquia',
        'SI' => 'Eslovenia',
        'ES' => 'España',
        'US' => 'Estados Unidos',
        'EE' => 'Estonia',
        'SZ' => 'Esuatini',
        'ET' => 'Etiopía',
        'PH' => 'Filipinas',
        'FI' => 'Finlandia',
        'FJ' => 'Fiyi',
        'FR' => 'Francia',
        'GA' => 'Gabón',
        'GM' => 'Gambia',
        'GE' => 'Georgia',
        'GH' => 'Ghana',
        'GD' => 'Granada',
        'GR' => 'Grecia',
        'GT' => 'Guatemala',
        'GN' => 'Guinea',
        'GQ' => 'Guinea Ecuatorial',
        'GW' => 'Guinea-Bisáu',
        'GY' => 'Guyana',
        'HT' => 'Haití',
        'HN' => 'Honduras',
        'HU' => 'Hungría',
        'IN' => 'India',
        'ID' => 'Indonesia',
        'IQ' => 'Irak',
        'IR' => 'Irán',
        'IE' => 'Irlanda',
        'IS' => 'Islandia',
        'MH' => 'Islas Marshall',
        'SB' => 'Islas Salomón',
        'IL' => 'Israel',
        'IT' => 'Italia',
        'JM' => 'Jamaica',
        'JP' => 'Japón',
        'JO' => 'Jordania',
        'KZ' => 'Kazajistán',
        'KE' => 'Kenia',
        'KG' => 'Kirguistán',
        'KI' => 'Kiribati',
        'XK' => 'Kosovo',
        'KW' => 'Kuwait',
        'LA' => 'Laos',
        'LS' => 'Lesoto',
        'LV' => 'Letonia',
        'LB' => 'Líbano',
        'LR' => 'Liberia',
        'LY' => 'Libia',
        'LI' => 'Liechtenstein',
        'LT' => 'Lituania',
        'LU' => 'Luxemburgo',
        'MK' => 'Macedonia del Norte',
        'MG' => 'Madagascar',
        'MY' => 'Malasia',
        'MW' => 'Malaui',
        'MV' => 'Maldivas',
        'ML' => 'Malí',
        'MT' => 'Malta',
        'MA' => 'Marruecos',
        'MU' => 'Mauricio',
        'MR' => 'Mauritania',
        'MX' => 'México',
        'FM' => 'Micronesia',
        'MD' => 'Moldavia',
        'MC' => 'Mónaco',
        'MN' => 'Mongolia',
        'ME' => 'Montenegro',
        'MZ' => 'Mozambique',
        'MM' => 'Myanmar',
        'NA' => 'Namibia',
        'NR' => 'Nauru',
        'NP' => 'Nepal',
        'NI' => 'Nicaragua',
        'NE' => 'Níger',
        'NG' => 'Nigeria',
        'NO' => 'Noruega',
        'NZ' => 'Nueva Zelanda',
        'OM' => 'Omán',
        'NL' => 'Países Bajos',
        'PK' => 'Pakistán',
        'PW' => 'Palaos',
        'PS' => 'Palestina',
        'PA' => 'Panamá',
        'PG' => 'Papúa Nueva Guinea',
        'PY' => 'Paraguay',
        'PE' => 'Perú',
        'PL' => 'Polonia',
        'PT' => 'Portugal',
        'GB' => 'Reino Unido',
        'CF' => 'República Centroafricana',
        'CZ' => 'República Checa',
        'CD' => 'República Democrática del Congo',
        'DO' => 'República Dominicana',
        'RW' => 'Ruanda',
        'RO' => 'Rumanía',
        'RU' => 'Rusia',
        'WS' => 'Samoa',
        'KN' => 'San Cristóbal y Nieves',
        'SM' => 'San Marino',
        'VC' => 'San Vicente y las Granadinas',
        'LC' => 'Santa Lucía',
        'ST' => 'Santo Tomé y Príncipe',
        'SN' => 'Senegal',
        'RS' => 'Serbia',
        'SC' => 'Seychelles',
        'SL' => 'Sierra Leona',
        'SG' => 'Singapur',
        'SY' => 'Siria',
        'SO' => 'Somalia',
        'LK' => 'Sri Lanka',
        'ZA' => 'Sudáfrica',
        'SD' => 'Sudán',
        'SS' => 'Sudán del Sur',
        'SE' => 'Suecia',
        'CH' => 'Suiza',
        'SR' => 'Surinam',
        'TH' => 'Tailandia',
        'TW' => 'Taiwán',
        'TZ' => 'Tanzania',
        'TJ' => 'Tayikistán',
        'TL' => 'Timor Oriental',
        'TG' => 'Togo',
        'TO' => 'Tonga',
        'TT' => 'Trinidad y Tobago',
        'TN' => 'Túnez',
        'TM' => 'Turkmenistán',
        'TR' => 'Turquía',
        'TV' => 'Tuvalu',
        'UA' => 'Ucrania',
        'UG' => 'Uganda',
        'UY' => 'Uruguay',
        'UZ' => 'Uzbekistán',
        'VU' => 'Vanuatu',
        'VE' => 'Venezuela',
        'VN' => 'Vietnam',
        'YE' => 'Yemen',
        'DJ' => 'Yibuti',
        'ZM' => 'Zambia',
        'ZW' => 'Zimbabue',
    ];

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        $names = array_values(self::NAMES);

        if (class_exists(Collator::class)) {
            $collator = new Collator('es');
            $collator->sort($names);

            return $names;
        }

        sort($names, SORT_NATURAL | SORT_FLAG_CASE);

        return $names;
    }

    public static function code(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        $upper = strtoupper($trimmed);
        if (isset(self::NAMES[$upper])) {
            return $upper;
        }

        $folded = self::fold($trimmed);
        foreach (self::NAMES as $code => $name) {
            if (self::fold($name) === $folded) {
                return $code;
            }
        }

        return null;
    }

    private static function fold(string $value): string
    {
        $value = mb_strtolower($value);

        return strtr($value, [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
            'ü' => 'u',
            'ñ' => 'n',
        ]);
    }
}
