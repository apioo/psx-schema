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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PSX\Schema\Generator\Normalizer;
use ReflectionClass;

/**
 * Names which contain digits must stay distinct and must be a valid identifier in every target language
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class DigitNameTest extends TestCase
{
    public static function normalizerProvider(): array
    {
        $classes = [
            Normalizer\CSharp::class,
            Normalizer\DefaultNormalizer::class,
            Normalizer\Go::class,
            Normalizer\GraphQL::class,
            Normalizer\Java::class,
            Normalizer\Php::class,
            Normalizer\Python::class,
            Normalizer\Ruby::class,
            Normalizer\Rust::class,
            Normalizer\Swift::class,
            Normalizer\TypeScript::class,
            Normalizer\VisualBasic::class,
        ];

        $result = [];
        foreach ($classes as $class) {
            $result[(new ReflectionClass($class))->getShortName()] = [new $class()];
        }

        return $result;
    }

    /**
     * Explicit expectations per normalizer, kind, and raw name, sorted alphabetically by normalizer.
     * Inferred values are provided so you only need to adjust exceptions per normalizer.
     *
     * @return array<string, array{0: class-string<Normalizer\NormalizerInterface>, 1: string, 2: string, 3: string, 4?: string}>
     */
    public static function explicitNameProvider(): array
    {
        $raw = ['image_36', 'address2', 'v2.1', '3d_model', '2fa', '36', 'a-b 4'];
        $kinds = ['argument', 'property', 'method', 'class'];

        $known = [
            // CSharp (PascalCase)
            Normalizer\CSharp::class . '|argument|image_36' => 'image36',
            Normalizer\CSharp::class . '|argument|address2' => 'address2',
            Normalizer\CSharp::class . '|argument|v2.1' => 'v21',
            Normalizer\CSharp::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\CSharp::class . '|argument|2fa' => 'twoFa',
            Normalizer\CSharp::class . '|argument|36' => 'three6',
            Normalizer\CSharp::class . '|argument|a-b 4' => 'aB4',
            Normalizer\CSharp::class . '|property|image_36' => 'Image36',
            Normalizer\CSharp::class . '|property|address2' => 'Address2',
            Normalizer\CSharp::class . '|property|v2.1' => 'V21',
            Normalizer\CSharp::class . '|property|3d_model' => 'ThreeDModel',
            Normalizer\CSharp::class . '|property|2fa' => 'TwoFa',
            Normalizer\CSharp::class . '|property|36' => 'Three6',
            Normalizer\CSharp::class . '|property|a-b 4' => 'AB4',
            Normalizer\CSharp::class . '|method|image_36' => 'SetImage36',
            Normalizer\CSharp::class . '|method|address2' => 'SetAddress2',
            Normalizer\CSharp::class . '|method|v2.1' => 'SetV21',
            Normalizer\CSharp::class . '|method|3d_model' => 'Set3dModel',
            Normalizer\CSharp::class . '|method|2fa' => 'Set2fa',
            Normalizer\CSharp::class . '|method|36' => 'Set36',
            Normalizer\CSharp::class . '|method|a-b 4' => 'SetAB4',
            Normalizer\CSharp::class . '|class|image_36' => 'Image36',
            Normalizer\CSharp::class . '|class|address2' => 'Address2',
            Normalizer\CSharp::class . '|class|v2.1' => 'V21',
            Normalizer\CSharp::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\CSharp::class . '|class|2fa' => 'TwoFa',
            Normalizer\CSharp::class . '|class|36' => 'Three6',
            Normalizer\CSharp::class . '|class|a-b 4' => 'AB4',

            // DefaultNormalizer (camelCase)
            Normalizer\DefaultNormalizer::class . '|argument|image_36' => 'image36',
            Normalizer\DefaultNormalizer::class . '|argument|address2' => 'address2',
            Normalizer\DefaultNormalizer::class . '|argument|v2.1' => 'v21',
            Normalizer\DefaultNormalizer::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\DefaultNormalizer::class . '|argument|2fa' => 'twoFa',
            Normalizer\DefaultNormalizer::class . '|argument|36' => 'three6',
            Normalizer\DefaultNormalizer::class . '|argument|a-b 4' => 'aB4',
            Normalizer\DefaultNormalizer::class . '|property|image_36' => 'image36',
            Normalizer\DefaultNormalizer::class . '|property|address2' => 'address2',
            Normalizer\DefaultNormalizer::class . '|property|v2.1' => 'v21',
            Normalizer\DefaultNormalizer::class . '|property|3d_model' => 'threeDModel',
            Normalizer\DefaultNormalizer::class . '|property|2fa' => 'twoFa',
            Normalizer\DefaultNormalizer::class . '|property|36' => 'three6',
            Normalizer\DefaultNormalizer::class . '|property|a-b 4' => 'aB4',
            Normalizer\DefaultNormalizer::class . '|method|image_36' => 'setImage36',
            Normalizer\DefaultNormalizer::class . '|method|address2' => 'setAddress2',
            Normalizer\DefaultNormalizer::class . '|method|v2.1' => 'setV21',
            Normalizer\DefaultNormalizer::class . '|method|3d_model' => 'set3dModel',
            Normalizer\DefaultNormalizer::class . '|method|2fa' => 'set2fa',
            Normalizer\DefaultNormalizer::class . '|method|36' => 'set36',
            Normalizer\DefaultNormalizer::class . '|method|a-b 4' => 'setAB4',
            Normalizer\DefaultNormalizer::class . '|class|image_36' => 'Image36',
            Normalizer\DefaultNormalizer::class . '|class|address2' => 'Address2',
            Normalizer\DefaultNormalizer::class . '|class|v2.1' => 'V21',
            Normalizer\DefaultNormalizer::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\DefaultNormalizer::class . '|class|2fa' => 'TwoFa',
            Normalizer\DefaultNormalizer::class . '|class|36' => 'Three6',
            Normalizer\DefaultNormalizer::class . '|class|a-b 4' => 'AB4',

            // Go (PascalCase)
            Normalizer\Go::class . '|argument|image_36' => 'image36',
            Normalizer\Go::class . '|argument|address2' => 'address2',
            Normalizer\Go::class . '|argument|v2.1' => 'v21',
            Normalizer\Go::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\Go::class . '|argument|2fa' => 'twoFa',
            Normalizer\Go::class . '|argument|36' => 'three6',
            Normalizer\Go::class . '|argument|a-b 4' => 'aB4',
            Normalizer\Go::class . '|property|image_36' => 'Image36',
            Normalizer\Go::class . '|property|address2' => 'Address2',
            Normalizer\Go::class . '|property|v2.1' => 'V21',
            Normalizer\Go::class . '|property|3d_model' => 'ThreeDModel',
            Normalizer\Go::class . '|property|2fa' => 'TwoFa',
            Normalizer\Go::class . '|property|36' => 'Three6',
            Normalizer\Go::class . '|property|a-b 4' => 'AB4',
            Normalizer\Go::class . '|method|image_36' => 'SetImage36',
            Normalizer\Go::class . '|method|address2' => 'SetAddress2',
            Normalizer\Go::class . '|method|v2.1' => 'SetV21',
            Normalizer\Go::class . '|method|3d_model' => 'Set3dModel',
            Normalizer\Go::class . '|method|2fa' => 'Set2fa',
            Normalizer\Go::class . '|method|36' => 'Set36',
            Normalizer\Go::class . '|method|a-b 4' => 'SetAB4',
            Normalizer\Go::class . '|class|image_36' => 'Image36',
            Normalizer\Go::class . '|class|address2' => 'Address2',
            Normalizer\Go::class . '|class|v2.1' => 'V21',
            Normalizer\Go::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\Go::class . '|class|2fa' => 'TwoFa',
            Normalizer\Go::class . '|class|36' => 'Three6',
            Normalizer\Go::class . '|class|a-b 4' => 'AB4',

            // GraphQL (camelCase)
            Normalizer\GraphQL::class . '|argument|image_36' => 'image36',
            Normalizer\GraphQL::class . '|argument|address2' => 'address2',
            Normalizer\GraphQL::class . '|argument|v2.1' => 'v21',
            Normalizer\GraphQL::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\GraphQL::class . '|argument|2fa' => 'twoFa',
            Normalizer\GraphQL::class . '|argument|36' => 'three6',
            Normalizer\GraphQL::class . '|argument|a-b 4' => 'aB4',
            Normalizer\GraphQL::class . '|property|image_36' => 'image36',
            Normalizer\GraphQL::class . '|property|address2' => 'address2',
            Normalizer\GraphQL::class . '|property|v2.1' => 'v21',
            Normalizer\GraphQL::class . '|property|3d_model' => 'threeDModel',
            Normalizer\GraphQL::class . '|property|2fa' => 'twoFa',
            Normalizer\GraphQL::class . '|property|36' => 'three6',
            Normalizer\GraphQL::class . '|property|a-b 4' => 'aB4',
            Normalizer\GraphQL::class . '|method|image_36' => 'setImage36',
            Normalizer\GraphQL::class . '|method|address2' => 'setAddress2',
            Normalizer\GraphQL::class . '|method|v2.1' => 'setV21',
            Normalizer\GraphQL::class . '|method|3d_model' => 'set3dModel',
            Normalizer\GraphQL::class . '|method|2fa' => 'set2fa',
            Normalizer\GraphQL::class . '|method|36' => 'set36',
            Normalizer\GraphQL::class . '|method|a-b 4' => 'setAB4',
            Normalizer\GraphQL::class . '|class|image_36' => 'Image36',
            Normalizer\GraphQL::class . '|class|address2' => 'Address2',
            Normalizer\GraphQL::class . '|class|v2.1' => 'V21',
            Normalizer\GraphQL::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\GraphQL::class . '|class|2fa' => 'TwoFa',
            Normalizer\GraphQL::class . '|class|36' => 'Three6',
            Normalizer\GraphQL::class . '|class|a-b 4' => 'AB4',

            // Java (camelCase)
            Normalizer\Java::class . '|argument|image_36' => 'image36',
            Normalizer\Java::class . '|argument|address2' => 'address2',
            Normalizer\Java::class . '|argument|v2.1' => 'v21',
            Normalizer\Java::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\Java::class . '|argument|2fa' => 'twoFa',
            Normalizer\Java::class . '|argument|36' => 'three6',
            Normalizer\Java::class . '|argument|a-b 4' => 'aB4',
            Normalizer\Java::class . '|property|image_36' => 'image36',
            Normalizer\Java::class . '|property|address2' => 'address2',
            Normalizer\Java::class . '|property|v2.1' => 'v21',
            Normalizer\Java::class . '|property|3d_model' => 'threeDModel',
            Normalizer\Java::class . '|property|2fa' => 'twoFa',
            Normalizer\Java::class . '|property|36' => 'three6',
            Normalizer\Java::class . '|property|a-b 4' => 'aB4',
            Normalizer\Java::class . '|method|image_36' => 'setImage36',
            Normalizer\Java::class . '|method|address2' => 'setAddress2',
            Normalizer\Java::class . '|method|v2.1' => 'setV21',
            Normalizer\Java::class . '|method|3d_model' => 'set3dModel',
            Normalizer\Java::class . '|method|2fa' => 'set2fa',
            Normalizer\Java::class . '|method|36' => 'set36',
            Normalizer\Java::class . '|method|a-b 4' => 'setAB4',
            Normalizer\Java::class . '|class|image_36' => 'Image36',
            Normalizer\Java::class . '|class|address2' => 'Address2',
            Normalizer\Java::class . '|class|v2.1' => 'V21',
            Normalizer\Java::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\Java::class . '|class|2fa' => 'TwoFa',
            Normalizer\Java::class . '|class|36' => 'Three6',
            Normalizer\Java::class . '|class|a-b 4' => 'AB4',

            // Php (camelCase)
            Normalizer\Php::class . '|argument|image_36' => 'image36',
            Normalizer\Php::class . '|argument|address2' => 'address2',
            Normalizer\Php::class . '|argument|v2.1' => 'v21',
            Normalizer\Php::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\Php::class . '|argument|2fa' => 'twoFa',
            Normalizer\Php::class . '|argument|36' => 'three6',
            Normalizer\Php::class . '|argument|a-b 4' => 'aB4',
            Normalizer\Php::class . '|property|image_36' => 'image36',
            Normalizer\Php::class . '|property|address2' => 'address2',
            Normalizer\Php::class . '|property|v2.1' => 'v21',
            Normalizer\Php::class . '|property|3d_model' => 'threeDModel',
            Normalizer\Php::class . '|property|2fa' => 'twoFa',
            Normalizer\Php::class . '|property|36' => 'three6',
            Normalizer\Php::class . '|property|a-b 4' => 'aB4',
            Normalizer\Php::class . '|method|image_36' => 'setImage36',
            Normalizer\Php::class . '|method|address2' => 'setAddress2',
            Normalizer\Php::class . '|method|v2.1' => 'setV21',
            Normalizer\Php::class . '|method|3d_model' => 'set3dModel',
            Normalizer\Php::class . '|method|2fa' => 'set2fa',
            Normalizer\Php::class . '|method|36' => 'set36',
            Normalizer\Php::class . '|method|a-b 4' => 'setAB4',
            Normalizer\Php::class . '|class|image_36' => 'Image36',
            Normalizer\Php::class . '|class|address2' => 'Address2',
            Normalizer\Php::class . '|class|v2.1' => 'V21',
            Normalizer\Php::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\Php::class . '|class|2fa' => 'TwoFa',
            Normalizer\Php::class . '|class|36' => 'Three6',
            Normalizer\Php::class . '|class|a-b 4' => 'AB4',

            // Python (snake_case)
            Normalizer\Python::class . '|argument|image_36' => 'image_36',
            Normalizer\Python::class . '|argument|address2' => 'address2',
            Normalizer\Python::class . '|argument|v2.1' => 'v2_1',
            Normalizer\Python::class . '|argument|3d_model' => 'three_d_model',
            Normalizer\Python::class . '|argument|2fa' => 'two_fa',
            Normalizer\Python::class . '|argument|36' => 'three_6',
            Normalizer\Python::class . '|argument|a-b 4' => 'a_b_4',
            Normalizer\Python::class . '|property|image_36' => 'image_36',
            Normalizer\Python::class . '|property|address2' => 'address2',
            Normalizer\Python::class . '|property|v2.1' => 'v2_1',
            Normalizer\Python::class . '|property|3d_model' => 'three_d_model',
            Normalizer\Python::class . '|property|2fa' => 'two_fa',
            Normalizer\Python::class . '|property|36' => 'three_6',
            Normalizer\Python::class . '|property|a-b 4' => 'a_b_4',
            Normalizer\Python::class . '|method|image_36' => 'set_image_36',
            Normalizer\Python::class . '|method|address2' => 'set_address2',
            Normalizer\Python::class . '|method|v2.1' => 'set_v2_1',
            Normalizer\Python::class . '|method|3d_model' => 'set_3d_model',
            Normalizer\Python::class . '|method|2fa' => 'set_2fa',
            Normalizer\Python::class . '|method|36' => 'set_36',
            Normalizer\Python::class . '|method|a-b 4' => 'set_a_b_4',
            Normalizer\Python::class . '|class|image_36' => 'Image36',
            Normalizer\Python::class . '|class|address2' => 'Address2',
            Normalizer\Python::class . '|class|v2.1' => 'V21',
            Normalizer\Python::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\Python::class . '|class|2fa' => 'TwoFa',
            Normalizer\Python::class . '|class|36' => 'Three6',
            Normalizer\Python::class . '|class|a-b 4' => 'AB4',

            // Ruby (snake_case for members, PascalCase for class)
            Normalizer\Ruby::class . '|argument|image_36' => 'image_36',
            Normalizer\Ruby::class . '|argument|address2' => 'address2',
            Normalizer\Ruby::class . '|argument|v2.1' => 'v2_1',
            Normalizer\Ruby::class . '|argument|3d_model' => 'three_d_model',
            Normalizer\Ruby::class . '|argument|2fa' => 'two_fa',
            Normalizer\Ruby::class . '|argument|36' => 'three_6',
            Normalizer\Ruby::class . '|argument|a-b 4' => 'a_b_4',
            Normalizer\Ruby::class . '|property|image_36' => 'image_36',
            Normalizer\Ruby::class . '|property|address2' => 'address2',
            Normalizer\Ruby::class . '|property|v2.1' => 'v2_1',
            Normalizer\Ruby::class . '|property|3d_model' => 'three_d_model',
            Normalizer\Ruby::class . '|property|2fa' => 'two_fa',
            Normalizer\Ruby::class . '|property|36' => 'three_6',
            Normalizer\Ruby::class . '|property|a-b 4' => 'a_b_4',
            Normalizer\Ruby::class . '|method|image_36' => 'set_image_36',
            Normalizer\Ruby::class . '|method|address2' => 'set_address2',
            Normalizer\Ruby::class . '|method|v2.1' => 'set_v2_1',
            Normalizer\Ruby::class . '|method|3d_model' => 'set_3d_model',
            Normalizer\Ruby::class . '|method|2fa' => 'set_2fa',
            Normalizer\Ruby::class . '|method|36' => 'set_36',
            Normalizer\Ruby::class . '|method|a-b 4' => 'set_a_b_4',
            Normalizer\Ruby::class . '|class|image_36' => 'Image36',
            Normalizer\Ruby::class . '|class|address2' => 'Address2',
            Normalizer\Ruby::class . '|class|v2.1' => 'V21',
            Normalizer\Ruby::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\Ruby::class . '|class|2fa' => 'TwoFa',
            Normalizer\Ruby::class . '|class|36' => 'Three6',
            Normalizer\Ruby::class . '|class|a-b 4' => 'AB4',

            // Rust (snake_case)
            Normalizer\Rust::class . '|argument|image_36' => 'image_36',
            Normalizer\Rust::class . '|argument|address2' => 'address2',
            Normalizer\Rust::class . '|argument|v2.1' => 'v2_1',
            Normalizer\Rust::class . '|argument|3d_model' => 'three_d_model',
            Normalizer\Rust::class . '|argument|2fa' => 'two_fa',
            Normalizer\Rust::class . '|argument|36' => 'three_6',
            Normalizer\Rust::class . '|argument|a-b 4' => 'a_b_4',
            Normalizer\Rust::class . '|property|image_36' => 'image_36',
            Normalizer\Rust::class . '|property|address2' => 'address2',
            Normalizer\Rust::class . '|property|v2.1' => 'v2_1',
            Normalizer\Rust::class . '|property|3d_model' => 'three_d_model',
            Normalizer\Rust::class . '|property|2fa' => 'two_fa',
            Normalizer\Rust::class . '|property|36' => 'three_6',
            Normalizer\Rust::class . '|property|a-b 4' => 'a_b_4',
            Normalizer\Rust::class . '|method|image_36' => 'set_image_36',
            Normalizer\Rust::class . '|method|address2' => 'set_address2',
            Normalizer\Rust::class . '|method|v2.1' => 'set_v2_1',
            Normalizer\Rust::class . '|method|3d_model' => 'set_3d_model',
            Normalizer\Rust::class . '|method|2fa' => 'set_2fa',
            Normalizer\Rust::class . '|method|36' => 'set_36',
            Normalizer\Rust::class . '|method|a-b 4' => 'set_a_b_4',
            Normalizer\Rust::class . '|class|image_36' => 'Image36',
            Normalizer\Rust::class . '|class|address2' => 'Address2',
            Normalizer\Rust::class . '|class|v2.1' => 'V21',
            Normalizer\Rust::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\Rust::class . '|class|2fa' => 'TwoFa',
            Normalizer\Rust::class . '|class|36' => 'Three6',
            Normalizer\Rust::class . '|class|a-b 4' => 'AB4',

            // Swift (camelCase)
            Normalizer\Swift::class . '|argument|image_36' => 'image36',
            Normalizer\Swift::class . '|argument|address2' => 'address2',
            Normalizer\Swift::class . '|argument|v2.1' => 'v21',
            Normalizer\Swift::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\Swift::class . '|argument|2fa' => 'twoFa',
            Normalizer\Swift::class . '|argument|36' => 'three6',
            Normalizer\Swift::class . '|argument|a-b 4' => 'aB4',
            Normalizer\Swift::class . '|property|image_36' => 'image36',
            Normalizer\Swift::class . '|property|address2' => 'address2',
            Normalizer\Swift::class . '|property|v2.1' => 'v21',
            Normalizer\Swift::class . '|property|3d_model' => 'threeDModel',
            Normalizer\Swift::class . '|property|2fa' => 'twoFa',
            Normalizer\Swift::class . '|property|36' => 'three6',
            Normalizer\Swift::class . '|property|a-b 4' => 'aB4',
            Normalizer\Swift::class . '|method|image_36' => 'setImage36',
            Normalizer\Swift::class . '|method|address2' => 'setAddress2',
            Normalizer\Swift::class . '|method|v2.1' => 'setV21',
            Normalizer\Swift::class . '|method|3d_model' => 'set3dModel',
            Normalizer\Swift::class . '|method|2fa' => 'set2fa',
            Normalizer\Swift::class . '|method|36' => 'set36',
            Normalizer\Swift::class . '|method|a-b 4' => 'setAB4',
            Normalizer\Swift::class . '|class|image_36' => 'Image36',
            Normalizer\Swift::class . '|class|address2' => 'Address2',
            Normalizer\Swift::class . '|class|v2.1' => 'V21',
            Normalizer\Swift::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\Swift::class . '|class|2fa' => 'TwoFa',
            Normalizer\Swift::class . '|class|36' => 'Three6',
            Normalizer\Swift::class . '|class|a-b 4' => 'AB4',

            // TypeScript (camelCase)
            Normalizer\TypeScript::class . '|argument|image_36' => 'image36',
            Normalizer\TypeScript::class . '|argument|address2' => 'address2',
            Normalizer\TypeScript::class . '|argument|v2.1' => 'v21',
            Normalizer\TypeScript::class . '|argument|3d_model' => 'threeDModel',
            Normalizer\TypeScript::class . '|argument|2fa' => 'twoFa',
            Normalizer\TypeScript::class . '|argument|36' => 'three6',
            Normalizer\TypeScript::class . '|argument|a-b 4' => 'aB4',
            Normalizer\TypeScript::class . '|property|image_36' => 'image36',
            Normalizer\TypeScript::class . '|property|address2' => 'address2',
            Normalizer\TypeScript::class . '|property|v2.1' => 'v21',
            Normalizer\TypeScript::class . '|property|3d_model' => 'threeDModel',
            Normalizer\TypeScript::class . '|property|2fa' => 'twoFa',
            Normalizer\TypeScript::class . '|property|36' => 'three6',
            Normalizer\TypeScript::class . '|property|a-b 4' => 'aB4',
            Normalizer\TypeScript::class . '|method|image_36' => 'setImage36',
            Normalizer\TypeScript::class . '|method|address2' => 'setAddress2',
            Normalizer\TypeScript::class . '|method|v2.1' => 'setV21',
            Normalizer\TypeScript::class . '|method|3d_model' => 'set3dModel',
            Normalizer\TypeScript::class . '|method|2fa' => 'set2fa',
            Normalizer\TypeScript::class . '|method|36' => 'set36',
            Normalizer\TypeScript::class . '|method|a-b 4' => 'setAB4',
            Normalizer\TypeScript::class . '|class|image_36' => 'Image36',
            Normalizer\TypeScript::class . '|class|address2' => 'Address2',
            Normalizer\TypeScript::class . '|class|v2.1' => 'V21',
            Normalizer\TypeScript::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\TypeScript::class . '|class|2fa' => 'TwoFa',
            Normalizer\TypeScript::class . '|class|36' => 'Three6',
            Normalizer\TypeScript::class . '|class|a-b 4' => 'AB4',

            // VisualBasic (PascalCase)
            Normalizer\VisualBasic::class . '|argument|image_36' => 'Image36',
            Normalizer\VisualBasic::class . '|argument|address2' => 'Address2',
            Normalizer\VisualBasic::class . '|argument|v2.1' => 'V21',
            Normalizer\VisualBasic::class . '|argument|3d_model' => 'ThreeDModel',
            Normalizer\VisualBasic::class . '|argument|2fa' => 'TwoFa',
            Normalizer\VisualBasic::class . '|argument|36' => 'Three6',
            Normalizer\VisualBasic::class . '|argument|a-b 4' => 'AB4',
            Normalizer\VisualBasic::class . '|property|image_36' => 'Image36',
            Normalizer\VisualBasic::class . '|property|address2' => 'Address2',
            Normalizer\VisualBasic::class . '|property|v2.1' => 'V21',
            Normalizer\VisualBasic::class . '|property|3d_model' => 'ThreeDModel',
            Normalizer\VisualBasic::class . '|property|2fa' => 'TwoFa',
            Normalizer\VisualBasic::class . '|property|36' => 'Three6',
            Normalizer\VisualBasic::class . '|property|a-b 4' => 'AB4',
            Normalizer\VisualBasic::class . '|method|image_36' => 'SetImage36',
            Normalizer\VisualBasic::class . '|method|address2' => 'SetAddress2',
            Normalizer\VisualBasic::class . '|method|v2.1' => 'SetV21',
            Normalizer\VisualBasic::class . '|method|3d_model' => 'Set3dModel',
            Normalizer\VisualBasic::class . '|method|2fa' => 'Set2fa',
            Normalizer\VisualBasic::class . '|method|36' => 'Set36',
            Normalizer\VisualBasic::class . '|method|a-b 4' => 'SetAB4',
            Normalizer\VisualBasic::class . '|class|image_36' => 'Image36',
            Normalizer\VisualBasic::class . '|class|address2' => 'Address2',
            Normalizer\VisualBasic::class . '|class|v2.1' => 'V21',
            Normalizer\VisualBasic::class . '|class|3d_model' => 'ThreeDModel',
            Normalizer\VisualBasic::class . '|class|2fa' => 'TwoFa',
            Normalizer\VisualBasic::class . '|class|36' => 'Three6',
            Normalizer\VisualBasic::class . '|class|a-b 4' => 'AB4',
        ];

        $cases = [];
        foreach (self::normalizerProvider() as $shortName => [$normalizer]) {
            $class = $normalizer::class;
            foreach ($kinds as $kind) {
                foreach ($raw as $name) {
                    $key = $class . '|' . $kind . '|' . $name;
                    $label = $shortName . ' ' . $kind . ' ' . $name;
                    $expected = $known[$key];

                    if ($kind === 'method') {
                        $cases[$label] = [$class, $kind, $name, $expected, 'set'];
                    } else {
                        $cases[$label] = [$class, $kind, $name, $expected];
                    }
                }
            }
        }

        return $cases;
    }

    #[DataProvider('explicitNameProvider')]
    public function testExplicitNames(
        string $normalizerClass,
        string $kind,
        string $raw,
        string $expected,
        ?string $prefix = null
    ): void {
        $normalizer = new $normalizerClass();
        $actual = $prefix !== null
            ? $normalizer->$kind($prefix, $raw)
            : $normalizer->$kind($raw);

        $this->assertSame($expected, $actual);
    }
}
