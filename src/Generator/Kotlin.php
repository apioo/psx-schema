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

use PSX\Schema\Generator\Normalizer\NormalizerInterface;
use PSX\Schema\Generator\Type\GeneratorInterface;
use PSX\Schema\Type\ArrayDefinitionType;
use PSX\Schema\Type\DefinitionTypeAbstract;
use PSX\Schema\Type\MapDefinitionType;
use PSX\Schema\Type\StructDefinitionType;

/**
 * Kotlin
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class Kotlin extends CodeGeneratorAbstract
{
    public function getFileName(string $file): string
    {
        return $file . '.kt';
    }

    protected function newTypeGenerator(array $mapping): GeneratorInterface
    {
        return new Type\Kotlin($mapping, $this->normalizer);
    }

    protected function newNormalizer(): NormalizerInterface
    {
        return new Normalizer\Kotlin();
    }

    protected function writeStruct(Code\Name $name, array $properties, ?string $extends, ?array $generics, ?array $templates, StructDefinitionType $origin): string
    {
        $code = '';

        $discriminator = $origin->getDiscriminator();
        if ($discriminator !== null) {
            $code.= '@JsonTypeInfo(use = JsonTypeInfo.Id.NAME, property = "' . $discriminator . '")' . "\n";
        }

        $mapping = $origin->getMapping();
        if ($mapping !== null) {
            $types = [];
            foreach ($mapping as $class => $value) {
                $types[] = $this->indent . 'JsonSubTypes.Type(value = ' . $this->normalizer->class($class) . '::class, name = "' . addcslashes($value, '"\\$') . '")';
            }
            $code.= '@JsonSubTypes(' . "\n" . implode(',' . "\n", $types) . "\n" . ')' . "\n";
        }

        $code.= 'open ' . ($origin->getBase() === true ? 'abstract ' : '') . 'class ' . $name->getClass();

        if (!empty($generics)) {
            $code.= $this->generator->getGenericDefinition($generics);
        }

        if (!empty($extends)) {
            $code.= ' : ' . $extends;
            if (!empty($templates)) {
                $code.= $this->generator->getGenericDefinition($templates);
            }
        }

        // the discriminator is written by Jackson through the type info
        $properties = array_filter($properties, fn(Code\Property $property) => !$this->isDiscriminator($property->getName()->getRaw(), $origin));

        // a subclass can not pass its own properties to the constructor of the parent, so it declares them in the body
        // and calls the constructor of the parent without arguments, which requires that the parent has defaults
        $inherits = !empty($extends);
        $code.= $inherits ? '() {' . "\n" : ' (' . "\n";

        $sortedProperties = array_merge(
            $this->getPropertiesByNullable($properties, false),
            $this->getPropertiesByNullable($properties, true),
        );

        foreach ($sortedProperties as $property) {
            /** @var Code\Property $property */
            $nullable = $property->isNullable() === false && !$inherits ? '' : '?';

            $default = '';
            $defaultValue = $property->getDefault();
            if ($defaultValue !== null) {
                $default = ' = "' . addcslashes($defaultValue, '"\\') . '"';
            } elseif ($property->isNullable() !== false || $inherits)  {
                $default = ' = null';
            }

            $code.= $this->indent . '@JsonProperty("' . $property->getName()->getRaw() . '")' . "\n";

            if ($property->isDeprecated() === true) {
                $code.= $this->indent . '@Deprecated(message = "Deprecated", level = DeprecationLevel.WARNING)' . "\n";
            }

            $code.= $this->indent . 'var ' . $property->getName()->getProperty() . ': ' . $property->getType() . $nullable . $default . ($inherits ? '' : ',') . "\n";
            $code.= "\n";
        }

        $code.= $inherits ? '}' . "\n" : ')' . "\n";

        return $code;
    }

    protected function writeMap(Code\Name $name, string $type, MapDefinitionType $origin): string
    {
        $code = 'open class ' . $name->getClass() . ' : HashMap<String, ' . $type . '>() {' . "\n";
        $code.= '}' . "\n";

        return $code;
    }

    protected function writeArray(Code\Name $name, string $type, ArrayDefinitionType $origin): string
    {
        $code = 'open class ' . $name->getClass() . ' : ArrayList<' . $type . '>() {' . "\n";
        $code.= '}' . "\n";

        return $code;
    }

    protected function writeHeader(DefinitionTypeAbstract $origin, Code\Name $className): string
    {
        $code = '';

        if (!empty($this->namespace)) {
            $code.= 'package ' . $this->namespace . ';' . "\n";
            $code.= "\n";
        }

        $imports = $this->getImports($origin);
        if (!empty($imports)) {
            $code.= "\n";
            $code.= implode("\n", $imports);
            $code.= "\n";
        }

        $comment = $origin->getDescription();
        if (!empty($comment)) {
            $code.= "\n";
            $code.= '/**' . "\n";
            $code.= ' * ' . $comment . "\n";
            $code.= ' */';
        }

        return $code;
    }

    private function isDiscriminator(string $propertyName, StructDefinitionType $type): bool
    {
        if ($type->getDiscriminator() === $propertyName) {
            return true;
        }

        $target = $type->getParent()?->getTarget();
        if (empty($target)) {
            return false;
        }

        $parent = $this->definitions->getType($target);

        return $parent instanceof StructDefinitionType && $this->isDiscriminator($propertyName, $parent);
    }

    private function getImports(DefinitionTypeAbstract $origin): array
    {
        $imports = [];

        if ($origin instanceof StructDefinitionType) {
            $imports[] = 'import com.fasterxml.jackson.annotation.*';
        }

        return $imports;
    }

    private function getPropertiesByNullable(array $properties, bool $nullable): array
    {
        $result = [];
        foreach ($properties as $property) {
            /** @var Code\Property $property */
            if ($nullable === false) {
                if ($property->isNullable() === false) {
                    $result[] = $property;
                }
            } else {
                if ($property->isNullable() !== false) {
                    $result[] = $property;
                }
            }
        }

        return $result;
    }
}
