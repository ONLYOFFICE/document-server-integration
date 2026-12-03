<?php

/**
 * (c) Copyright Ascensio System SIA 2026
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace App\Repositories;

class LanguageRepository
{
    private array $languages = [
        'en' => 'English',
        'af' => 'Afrikaans',
        'sq-AL' => 'Albanian (Albania)',
        'am' => 'Amharic',
        'ar' => 'Arabic',
        'hy' => 'Armenian',
        'as' => 'Assamese',
        'az' => 'Azerbaijani',
        'eu' => 'Basque',
        'be' => 'Belarusian',
        'bn' => 'Bengali',
        'bs-BA' => 'Bosnian',
        'bg' => 'Bulgarian',
        'ca' => 'Catalan',
        'zh' => 'Chinese (Simplified)',
        'zh-TW' => 'Chinese (Traditional)',
        'cs' => 'Czech',
        'da' => 'Danish',
        'prs-AF' => 'Dari',
        'nl' => 'Dutch',
        'en-GB' => 'English (United Kingdom)',
        'et' => 'Estonian',
        'fil' => 'Filipino',
        'fi' => 'Finnish',
        'fr' => 'French',
        'fr-CA' => 'French (Canada)',
        'gl' => 'Galego',
        'ka-GE' => 'Georgian',
        'de' => 'German',
        'el' => 'Greek',
        'gu-IN' => 'Gujarati',
        'he-IL' => 'Hebrew (Israel)',
        'hi-IN' => 'Hindi',
        'hu' => 'Hungarian',
        'is-IS' => 'Icelandic',
        'id' => 'Indonesian',
        'ga-IE' => 'Irish',
        'it' => 'Italian',
        'ja' => 'Japanese',
        'km-KH' => 'Khmer',
        'kok-IN' => 'Konkani',
        'ko' => 'Korean',
        'ky-KG' => 'Kyrgyz',
        'lo' => 'Lao',
        'lv' => 'Latvian',
        'lt-LT' => 'Lithuanian',
        'lb-LU' => 'Luxembourgish',
        'mk-MK' => 'Macedonian',
        'ms' => 'Malay (Malaysia)',
        'ml-IN' => 'Malayalam',
        'mt-MT' => 'Maltese',
        'mi-NZ' => 'Maori',
        'mr-IN' => 'Marathi',
        'mn-MN' => 'Mongolian',
        'ne-NP' => 'Nepali',
        'no' => 'Norwegian',
        'nn-NO' => 'Norwegian Nynorsk',
        'or-IN' => 'Odia',
        'fa-IR' => 'Persian',
        'pl' => 'Polish',
        'pt' => 'Portuguese (Brazil)',
        'pt-PT' => 'Portuguese (Portugal)',
        'pa-IN' => 'Punjabi',
        'qu-PE' => 'Quechua',
        'ro' => 'Romanian',
        'ru' => 'Russian',
        'gd-GB' => 'Scottish Gaelic',
        'sr-Cyrl-BA' => 'Serbian (Cyrillic, Bosnia and Herzegovina)',
        'sr-Latn-RS' => 'Serbian',
        'sd-PK' => 'Sindhi',
        'si' => 'Sinhala (Sri Lanka)',
        'sk' => 'Slovak',
        'sl' => 'Slovenian',
        'es' => 'Spanish',
        'es-MX' => 'Spanish (Mexico)',
        'sw-KE' => 'Swahili',
        'sv' => 'Swedish',
        'ta-IN' => 'Tamil',
        'tt-RU' => 'Tatar',
        'te-IN' => 'Telugu',
        'th' => 'Thai',
        'tr' => 'Turkish',
        'tk-TM' => 'Turkmen',
        'uk' => 'Ukrainian',
        'ur' => 'Urdu',
        'ug-CN' => 'Uyghur',
        'uz-UZ' => 'Uzbek',
        'vi' => 'Vietnamese',
        'cy-GB' => 'Welsh',
        'aa-AA' => 'Test Language',
    ];

    public function all(): array
    {
        return $this->languages;
    }
}
