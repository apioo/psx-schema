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

namespace PSX\Schema\Generator\Normalizer;

/**
 * Go
 *
 * Follows the naming conventions of the Go community. A common initialism like ID or JSON is written in upper case
 * (UserID instead of UserId) and a reserved keyword is replaced with a short word instead of a prefixed underscore
 * (typ instead of _type).
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class Go extends NormalizerAbstract
{
    /**
     * The list of initialisms which are also used by golint and staticcheck
     */
    private const INITIALISMS = [
        'acl', 'api', 'ascii', 'cpu', 'css', 'dns', 'eof', 'guid', 'html', 'http', 'https', 'id', 'ip', 'json', 'lhs',
        'qps', 'ram', 'rhs', 'rpc', 'sla', 'smtp', 'sql', 'ssh', 'tcp', 'tls', 'ttl', 'udp', 'ui', 'uid', 'uuid',
        'uri', 'url', 'utf8', 'vm', 'xml', 'xmpp', 'xsrf', 'xss',
    ];

    private const REPLACEMENTS = [
        'chan' => 'ch',
        'default' => 'def',
        'func' => 'fn',
        'interface' => 'iface',
        'map' => 'm',
        'package' => 'pkg',
        'range' => 'rng',
        'select' => 'sel',
        'type' => 'typ',
        'var' => 'variable',
    ];

    protected function getPropertyStyle(): int
    {
        return self::PASCAL_CASE;
    }

    protected function hasPropertyReserved(): bool
    {
        return false;
    }

    protected function getMethodStyle(): int
    {
        return self::PASCAL_CASE;
    }

    protected function getFileStyle(): int
    {
        return self::SNAKE_CASE;
    }

    protected function getKeywords(): array
    {
        return [
            'break',
            'case',
            'chan',
            'const',
            'continue',
            'default',
            'defer',
            'else',
            'fallthrough',
            'for',
            'func',
            'go',
            'goto',
            'if',
            'import',
            'interface',
            'map',
            'package',
            'range',
            'return',
            'select',
            'struct',
            'switch',
            'type',
            'var',
        ];
    }

    public function argument(string ...$name): string
    {
        return $this->applyInitialisms(parent::argument(...$name));
    }

    public function property(string ...$name): string
    {
        return $this->applyInitialisms(parent::property(...$name));
    }

    public function method(string ...$name): string
    {
        return $this->applyInitialisms(parent::method(...$name));
    }

    public function class(string ...$name): string
    {
        return $this->applyInitialisms(parent::class(...$name));
    }

    protected function makeReservedNameUsable(string $name): string
    {
        return self::REPLACEMENTS[$name] ?? $name . 'Value';
    }

    private function applyInitialisms(string $name): string
    {
        if (!preg_match_all('/[A-Z]+(?![a-z])|[A-Z][a-z0-9]*|[a-z0-9]+|_+/', $name, $matches)) {
            return $name;
        }

        $result = '';
        foreach ($matches[0] as $index => $word) {
            if (in_array(strtolower($word), self::INITIALISMS, true)) {
                // a name which starts with a lower case letter (argument) keeps its first word in lower case
                $word = $index === 0 && ctype_lower($name[0]) ? strtolower($word) : strtoupper($word);
            }

            $result.= $word;
        }

        return $result;
    }
}
