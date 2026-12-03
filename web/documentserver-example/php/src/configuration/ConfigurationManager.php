<?php
//
// (c) Copyright Ascensio System SIA 2026
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.
//

namespace Example\Configuration;

use Example\Common\Path;
use Example\Common\URL;

class ConfigurationManager
{
    public string $version = '1.16.0';

    public function getVersion(): string
    {
        return $this -> version;
    }

    public function exampleURL(): ?URL
    {
        $url = getenv('EXAMPLE_URL');
        if (!$url) {
            return null;
        }
        return new URL($url);
    }

    public function documentServerPublicURL(): URL
    {
        $url = getenv('DOCUMENT_SERVER_PUBLIC_URL') ?: 'http://documentserver';
        return new URL($url);
    }

    public function documentServerPrivateURL(): URL
    {
        $url = getenv('DOCUMENT_SERVER_PRIVATE_URL');
        if (!$url) {
            return $this->documentServerPublicURL();
        }
        return new URL($url);
    }

    public function documentServerAPIURL(): URL
    {
        $serverURL = $this->documentServerPublicURL();
        $path = getenv('DOCUMENT_SERVER_API_PATH')
            ?: 'web-apps/apps/api/documents/api.js';
        return $serverURL->joinPath($path);
    }

    public function documentServerPreloaderURL(): URL
    {
        $serverURL = $this->documentServerPublicURL();
        $path = getenv('DOCUMENT_SERVER_PRELOADER_PATH')
            ?: 'web-apps/apps/api/documents/preload.html';
        return $serverURL->joinPath($path);
    }

    public function documentServerCommandURL(): URL
    {
        $serverURL = $this->documentServerPrivateURL();
        $path = getenv('DOCUMENT_SERVER_COMMAND_PATH')
            ?: 'command';
        return $serverURL->joinPath($path);
    }

    public function documentServerConverterURL(): URL
    {
        $serverURL = $this->documentServerPrivateURL();
        $path = getenv('DOCUMENT_SERVER_CONVERTER_PATH')
            ?: 'converter';
        return $serverURL->joinPath($path);
    }

    public function jwtSecret(): string
    {
        $secret = getenv('JWT_SECRET');
        return $secret === false ? 'developer-only-not-a-real-secret' : $secret;
    }

    public function jwtHeader(): string
    {
        return getenv('JWT_HEADER') ?: 'Authorization';
    }

    public function jwtExpiresIn(): int
    {
        $expiresIn = getenv('JWT_EXPIRES_IN');
        if (!$expiresIn) {
            return 5;
        }
        return intval($expiresIn);
    }

    public function jwtUseForRequest(): bool
    {
        $use = getenv('JWT_USE_FOR_REQUEST');
        if (!$use) {
            return true;
        }
        return filter_var($use, FILTER_VALIDATE_BOOLEAN);
    }

    public function sslVerifyPeerModeEnabled(): bool
    {
        $enabled = getenv('SSL_VERIFY_PEER_MODE_ENABLED');
        if (!$enabled) {
            return false;
        }
        return filter_var($enabled, FILTER_VALIDATE_BOOLEAN);
    }

    public function storagePath(): Path
    {
        $storagePath = getenv('STORAGE_PATH') ?: 'storage';
        $storageDirectory = new Path($storagePath);
        if ($storageDirectory->absolute()) {
            return $storageDirectory;
        }

        $storageStringDirectory = $storageDirectory->string();
        $currentDirectory = new Path(__DIR__);
        $directory = $currentDirectory
            ->joinPath('..')
            ->joinPath('..')
            ->joinPath($storageStringDirectory);
        return $directory->normalize();
    }

    public function singleUser(): bool
    {
        $single = getenv('SINGLE_USER');
        if (!$single) {
            return false;
        }
        return filter_var($single, FILTER_VALIDATE_BOOLEAN);
    }

    public function maximumFileSize(): int
    {
        $size = getenv('MAXIMUM_FILE_SIZE');
        if (!$size) {
            return 100 * 1024 * 1024;
        }
        return intval($size);
    }

    public function conversionTimeout(): int
    {
        $timeout = getenv('CONVERSION_TIMEOUT');
        if (!$timeout) {
            return 120 * 1000;
        }
        return intval($timeout);
    }

    public function enableForgotten(): bool
    {
        $enableForgotten = getenv('ENABLE_FORGOTTEN');
        return $enableForgotten !== false ? boolval($enableForgotten) : true;
    }

    /**
     * @return string[]
     */
    public function languages(): array
    {
        return [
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
            'sr-Cyrl-RS' => 'Serbian (Cyrillic)',
            'sr-Cyrl-BA' => 'Serbian (Cyrillic, Bosnia and Herzegovina)',
            'sr-Latn-RS' => 'Serbian (Latin)',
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
            'aa-AA' => 'Test Language'
        ];
    }
}
