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

namespace PSX\Schema\Tests\Generator\Normalizer;

use PHPUnit\Framework\TestCase;
use PSX\Schema\Generator\Normalizer\Go;

/**
 * GoNormalizerTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class GoNormalizerTest extends TestCase
{
    public function testInitialisms(): void
    {
        $normalizer = new Go();

        $this->assertSame('UserID', $normalizer->property('userId'));
        $this->assertSame('JSONURL', $normalizer->class('json_url'));
        $this->assertSame('GetHTTPStatus', $normalizer->method('get', 'http_status'));
        $this->assertSame('userID', $normalizer->argument('user_id'));
        $this->assertSame('id', $normalizer->argument('id'));
        $this->assertSame('Identifier', $normalizer->property('identifier'));
    }

    public function testReservedKeywords(): void
    {
        $normalizer = new Go();

        $this->assertSame('typ', $normalizer->argument('type'));
        $this->assertSame('variable', $normalizer->argument('var'));
        $this->assertSame('returnValue', $normalizer->argument('return'));
        $this->assertSame('Type', $normalizer->property('type'));
    }
}
