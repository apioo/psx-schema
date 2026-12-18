<?php
/*
 * PSX is an open source PHP framework to develop RESTful APIs.
 * For the current version and information visit <https://phpsx.org>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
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

namespace PSX\Schema\Generator;

use PSX\Record\Record;

/**
 * Config
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 *
 * @template-extends Record<mixed>
 */
class Config extends Record
{
    public const string NAMESPACE_NAME = 'namespace';

    /**
     * @deprecated the constant name NAMESPACE is deprecated since PHP 8.6, use NAMESPACE_NAME instead
     */
    public const string NAMESPACE = self::NAMESPACE_NAME;
    public const string MAPPING = 'mapping';
    public const string INDENT = 'indent';
    public const string HEADING = 'heading';
    public const string PREFIX = 'prefix';

    public function toString(): string
    {
        return base64_encode(json_encode($this));
    }

    public static function fromQueryString(?string $query): Config
    {
        $result = [];
        parse_str($query ?? '', $result);

        return self::from($result);
    }

    public static function fromBase64String(?string $config): Config
    {
        if (!empty($config)) {
            $data = json_decode(base64_decode($config));
        } else {
            $data = [];
        }

        if (is_iterable($data) || is_object($data)) {
            return self::from($data);
        } else {
            return new self();
        }
    }

    public static function of(string $namespace, array $mapping = []): Config
    {
        $config = new self();
        $config->put(self::NAMESPACE_NAME, $namespace);
        $config->put(self::MAPPING, $mapping);

        return $config;
    }
}
