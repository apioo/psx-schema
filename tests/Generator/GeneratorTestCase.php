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

use PSX\Schema\Generator\Code\Chunks;
use PSX\Schema\Generator\FileAwareInterface;
use PSX\Schema\Definitions;
use PSX\Schema\GeneratorInterface;
use PSX\Schema\Schema;
use PSX\Schema\Type\MapTypeInterface;
use PSX\Schema\Type\ReferencePropertyType;
use PSX\Schema\Type\StructDefinitionType;
use PSX\Schema\TypeUtil;
use PSX\Schema\SchemaInterface;
use PSX\Schema\Tests\SchemaTestCase;
use SebastianBergmann\Diff\Chunk;

/**
 * GeneratorTestCase
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
abstract class GeneratorTestCase extends SchemaTestCase
{
    protected function getComplexSchema(): SchemaInterface
    {
        return $this->schemaManager->getSchema(__DIR__ . '/resource/source_typeschema.json');
    }

    /**
     * Returns a copy of the schema without any maps, since those can not be described by a strict JSON Schema
     */
    protected function withoutMaps(SchemaInterface $schema): SchemaInterface
    {
        $definitions = new Definitions();
        $maps = [];

        foreach ($schema->getDefinitions()->getAllTypes() as $name => $type) {
            if ($type instanceof MapTypeInterface) {
                $maps[TypeUtil::split($name)[1]] = true;
            } else {
                $definitions->addType($name, clone $type);
            }
        }

        foreach ($definitions->getAllTypes() as $type) {
            if (!$type instanceof StructDefinitionType) {
                continue;
            }

            foreach ($type->getProperties() ?? [] as $name => $property) {
                if ($property instanceof MapTypeInterface || ($property instanceof ReferencePropertyType && isset($maps[TypeUtil::split($property->getTarget())[1]]))) {
                    $type->removeProperty($name);
                }
            }
        }

        return new Schema($definitions, $schema->getRoot());
    }

    protected function getOOPSchema(): SchemaInterface
    {
        return $this->schemaManager->getSchema(__DIR__ . '/resource/source_oop.json');
    }

    protected function getImportSchema(): SchemaInterface
    {
        return $this->schemaManager->getSchema(__DIR__ . '/resource/source_import.json');
    }

    protected function getUnionSchema(): SchemaInterface
    {
        return $this->schemaManager->getSchema(__DIR__ . '/resource/source_union.json');
    }

    protected function getTestSchema(): SchemaInterface
    {
        return $this->schemaManager->getSchema(__DIR__ . '/resource/source_test.json');
    }

    protected function getGenericSchema(): SchemaInterface
    {
        return $this->schemaManager->getSchema(__DIR__ . '/resource/source_generic.json');
    }

    protected function write(GeneratorInterface $generator, string|Chunks $result, string $baseDir): void
    {
        if ($generator instanceof FileAwareInterface && $result instanceof Chunks) {
            $chunks = new Chunks();
            foreach ($result->getChunks() as $identifier => $code) {
                $chunks->append($generator->getFileName($identifier), $generator->getFileContent($code));
            }

            iterator_to_array($chunks->writeToFolder($baseDir));
        } else {
            file_put_contents($baseDir . '/output.txt', (string) $result);
        }
    }
}
