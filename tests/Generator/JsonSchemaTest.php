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

namespace PSX\Schema\Tests\Generator;

use PSX\Schema\Definitions;
use PSX\Schema\Exception\GeneratorException;
use PSX\Schema\Generator\Config;
use PSX\Schema\Generator\JsonSchema;
use PSX\Schema\Generator\JsonSchemaOpenAI;
use PSX\Schema\Schema;
use PSX\Schema\Type\Factory\DefinitionTypeFactory;
use PSX\Schema\Type\Factory\PropertyTypeFactory;

/**
 * JsonSchemaTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class JsonSchemaTest extends GeneratorTestCase
{
    public function testGenerate(): void
    {
        $generator = new JsonSchema();

        $actual = $generator->generate($this->getSchema());
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateComplex(): void
    {
        $generator = new JsonSchema();

        $actual = (string) $generator->generate($this->getComplexSchema());
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema_complex.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateOOP(): void
    {
        $generator = new JsonSchema();

        $actual = (string) $generator->generate($this->getOOPSchema());
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema_oop.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateImport(): void
    {
        $generator = new JsonSchema();

        $actual = (string) $generator->generate($this->getImportSchema());
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema_import.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateResolveRefs(): void
    {
        $config = new Config();
        $config->put('inline_definitions', true);

        $generator = new JsonSchema($config);

        $actual = (string) $generator->generate($this->getSchema());
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema_resolve_refs.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateResolveRefsUnion(): void
    {
        $config = new Config();
        $config->put('inline_definitions', true);

        $generator = new JsonSchema($config);

        $schema = new Schema($this->getUnionSchema()->getDefinitions(), 'Common_FormContainer');

        $actual = (string) $generator->generate($schema);

        $this->assertStringNotContainsString('$ref', $actual);
        $this->assertStringContainsString('"oneOf"', $actual);
        $this->assertStringContainsString('"options"', $actual);
    }

    public function testGenerateResolveRefsRecursive(): void
    {
        $config = new Config();
        $config->put('inline_definitions', true);

        $generator = new JsonSchema($config);

        $this->expectException(GeneratorException::class);

        $generator->generate($this->getComplexSchema());
    }

    public function testGenerateRecursiveRoot(): void
    {
        $definitions = new Definitions();
        $struct = DefinitionTypeFactory::getStruct();
        $struct->addProperty('child', PropertyTypeFactory::getReference('Node'));
        $definitions->addType('Node', $struct);

        $actual = json_decode((string) (new JsonSchema())->generate(new Schema($definitions, 'Node')));

        $this->assertSame('#/definitions/Node', $actual->properties->child->{'$ref'});
        $this->assertObjectHasProperty('Node', $actual->definitions);
    }

    public function testGenerateRootUnion(): void
    {
        $schema = new Schema($this->getUnionSchema()->getDefinitions(), 'Common_FormElement');

        $actual = json_decode((string) (new JsonSchemaOpenAI())->generate($schema));

        $this->assertCount(4, $actual->anyOf);
        $this->assertSame(['http://fusio-project.org/ns/2015/form/input'], $actual->{'$defs'}->Common_FormElementInput->properties->type->enum);
    }

    public function testGenerateMultipleTimes(): void
    {
        $schema = $this->getSchema();
        $generator = new JsonSchema();

        $first = (string) $generator->generate($schema);
        (new JsonSchema(new Config()))->generate($schema);

        $this->assertJsonStringEqualsJsonString($first, (string) $generator->generate($schema));
    }

    public function testGenerateNullableTypes(): void
    {
        $array = PropertyTypeFactory::getArray(PropertyTypeFactory::getString());
        $array->setNullable(true);
        $reference = PropertyTypeFactory::getReference('B');
        $reference->setNullable(true);

        $struct = DefinitionTypeFactory::getStruct();
        $struct->addProperty('list', $array);
        $struct->addProperty('object', $reference);

        $definitions = new Definitions();
        $definitions->addType('A', $struct);
        $definitions->addType('B', DefinitionTypeFactory::getStruct());

        $actual = json_decode((string) (new JsonSchemaOpenAI())->generate(new Schema($definitions, 'A')));

        $this->assertSame(['array', 'null'], $actual->properties->list->type);
        $this->assertSame('#/$defs/B', $actual->properties->object->anyOf[0]->{'$ref'});
        $this->assertSame('null', $actual->properties->object->anyOf[1]->type);
    }

    public function testGeneratePropertyNameCollision(): void
    {
        $struct = DefinitionTypeFactory::getStruct();
        $struct->addProperty('a b', PropertyTypeFactory::getString());
        $struct->addProperty('a.b', PropertyTypeFactory::getString());

        $definitions = new Definitions();
        $definitions->addType('A', $struct);

        $this->expectException(GeneratorException::class);

        (new JsonSchemaOpenAI())->generate(new Schema($definitions, 'A'));
    }

    public function testGenerateRecursiveGeneric(): void
    {
        $node = DefinitionTypeFactory::getStruct();
        $node->addProperty('next', PropertyTypeFactory::getReference('Node'));
        $node->addProperty('value', PropertyTypeFactory::getGeneric('P'));

        $root = DefinitionTypeFactory::getStruct();
        $root->addProperty('node', PropertyTypeFactory::getReference('Node'));

        $definitions = new Definitions();
        $definitions->addType('Node', $node);
        $definitions->addType('Root', $root);

        $this->expectException(GeneratorException::class);

        (new JsonSchema())->generate(new Schema($definitions, 'Root'));
    }

    public function testGenerateOpenAIMode(): void
    {
        $config = new Config();
        $config->put('openai_mode', true);

        $generator = new JsonSchema($config);

        $actual = (string) $generator->generate($this->withoutMaps($this->getSchema()));
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema_openai_mode.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateOpenAIModeComplex(): void
    {
        $config = new Config();
        $config->put('openai_mode', true);

        $generator = new JsonSchema($config);

        $actual = (string) $generator->generate($this->withoutMaps($this->getComplexSchema()));
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema_openai_mode_complex.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateOpenAIModeGeneric(): void
    {
        $config = new Config();
        $config->put('openai_mode', true);

        $generator = new JsonSchema($config);

        $actual = (string) $generator->generate($this->withoutMaps($this->getGenericSchema()));
        $expect = file_get_contents(__DIR__ . '/resource/jsonschema/jsonschema_openai_mode_generic.json');

        $this->assertJsonStringEqualsJsonString($expect, $actual, $actual);
    }

    public function testGenerateResolveParentPropertiesOfDiscriminatedBase(): void
    {
        $config = new Config();
        $config->put('resolve_parent_properties', true);
        $config->put('discriminated_value_as_enum', true);

        $base = DefinitionTypeFactory::getStruct();
        $base->setBase(true);
        $base->setDiscriminator('element');
        $base->setMapping(['Input' => 'input']);
        $base->addProperty('element', PropertyTypeFactory::getString());
        $base->addProperty('name', PropertyTypeFactory::getString());

        $input = DefinitionTypeFactory::getStruct();
        $input->setParent(PropertyTypeFactory::getReference('Element'));
        $input->addProperty('type', PropertyTypeFactory::getString());

        $root = DefinitionTypeFactory::getStruct();
        $root->addProperty('element', PropertyTypeFactory::getReference('Element'));

        $definitions = new Definitions();
        $definitions->addType('Element', $base);
        $definitions->addType('Input', $input);
        $definitions->addType('Root', $root);

        $actual = (new JsonSchema($config))->toArray($definitions, 'Root');

        $this->assertEquals(['element', 'name', 'type'], array_keys($actual['definitions']['Input']['properties']));
        $this->assertEquals(['input'], $actual['definitions']['Input']['properties']['element']['enum']);
        $this->assertArrayHasKey('oneOf', $actual['definitions']['Element']);
    }

    public function testGenerateNullableMapValueAndArrayItem(): void
    {
        $config = new Config();
        $config->put('type_nullable', true);

        $root = DefinitionTypeFactory::getStruct();
        $root->addProperty('map', PropertyTypeFactory::getMap(PropertyTypeFactory::getString()->setNullable(true)));
        $root->addProperty('list', PropertyTypeFactory::getArray(PropertyTypeFactory::getString()->setNullable(true)));
        $root->addProperty('strict_map', PropertyTypeFactory::getMap(PropertyTypeFactory::getString()));

        $definitions = new Definitions();
        $definitions->addType('Root', $root);

        $actual = (new JsonSchema($config))->toArray($definitions, 'Root');

        $this->assertEquals(['string', 'null'], $actual['properties']['map']['additionalProperties']['type']);
        $this->assertEquals(['string', 'null'], $actual['properties']['list']['items']['type']);
        $this->assertEquals('string', $actual['properties']['strict_map']['additionalProperties']['type']);
    }

    public function testGenerateNullableMapValueAnyOf(): void
    {
        $config = new Config();
        $config->put('any_of_nullable', true);

        $root = DefinitionTypeFactory::getStruct();
        $root->addProperty('map', PropertyTypeFactory::getMap(PropertyTypeFactory::getString()->setNullable(true)));

        $definitions = new Definitions();
        $definitions->addType('Root', $root);

        $actual = (new JsonSchema($config))->toArray($definitions, 'Root');

        $this->assertEquals([['type' => 'string', 'nullable' => true], ['type' => 'null']], $actual['properties']['map']['additionalProperties']['anyOf']);
    }

    public function testGeneratePropertyNullable(): void
    {
        $config = new Config();
        $config->put('type_nullable', true);

        $actual = (new JsonSchema($config))->toArray($this->getNullableDefinitions(), 'Root');

        // a property without an explicit nullable value is only optional
        $this->assertEquals('integer', $actual['properties']['default']['type']);
        $this->assertEquals(['integer', 'null'], $actual['properties']['nullable']['type']);
        $this->assertEquals('integer', $actual['properties']['not_nullable']['type']);
        $this->assertEquals(['not_nullable'], $actual['required']);
    }

    public function testGeneratePropertyNullableByDefault(): void
    {
        $config = new Config();
        $config->put('type_nullable', true);
        $config->put('nullable_by_default', true);

        $actual = (new JsonSchema($config))->toArray($this->getNullableDefinitions(), 'Root');

        // a property without an explicit nullable value accepts null, only nullable false disallows null
        $this->assertEquals(['integer', 'null'], $actual['properties']['default']['type']);
        $this->assertEquals(['integer', 'null'], $actual['properties']['nullable']['type']);
        $this->assertEquals('integer', $actual['properties']['not_nullable']['type']);
        $this->assertEquals(['not_nullable'], $actual['required']);
    }

    public function testGeneratePropertyNullableByDefaultAnyOf(): void
    {
        $config = new Config();
        $config->put('any_of_nullable', true);
        $config->put('nullable_by_default', true);

        $actual = (new JsonSchema($config))->toArray($this->getNullableDefinitions(withReference: true), 'Root');

        $this->assertEquals([['$ref' => '#/definitions/Root'], ['type' => 'null']], $actual['properties']['ref']['anyOf']);
    }

    public function testGeneratePropertyNullableByDefaultWithoutNullableSyntax(): void
    {
        $config = new Config();
        $config->put('nullable_by_default', true);

        $actual = (new JsonSchema($config))->toArray($this->getNullableDefinitions(), 'Root');

        // without type_nullable or any_of_nullable we have no way to express null so the schema is not changed
        $this->assertEquals('integer', $actual['properties']['default']['type']);
    }

    public function testGeneratePropertyNullableAny(): void
    {
        $root = DefinitionTypeFactory::getStruct();
        $root->addProperty('value', PropertyTypeFactory::getAny());
        $root->addProperty('nullable_value', PropertyTypeFactory::getAny()->setNullable(true));

        $definitions = new Definitions();
        $definitions->addType('Root', $root);

        foreach (['type_nullable', 'any_of_nullable'] as $syntax) {
            $config = new Config();
            $config->put($syntax, true);
            $config->put('nullable_by_default', true);

            $actual = (new JsonSchema($config))->toArray($definitions, 'Root');

            // an any type accepts already null so the empty schema must stay an empty object
            $this->assertEquals(new \stdClass(), $actual['properties']['value'], $syntax);
            $this->assertEquals(new \stdClass(), $actual['properties']['nullable_value'], $syntax);
        }
    }

    private function getNullableDefinitions(bool $withReference = false): Definitions
    {
        $root = DefinitionTypeFactory::getStruct();
        $root->addProperty('default', PropertyTypeFactory::getInteger());
        $root->addProperty('nullable', PropertyTypeFactory::getInteger()->setNullable(true));
        $root->addProperty('not_nullable', PropertyTypeFactory::getInteger()->setNullable(false));

        if ($withReference) {
            $root->addProperty('ref', PropertyTypeFactory::getReference('Root'));
        }

        $definitions = new Definitions();
        $definitions->addType('Root', $root);

        return $definitions;
    }
}
