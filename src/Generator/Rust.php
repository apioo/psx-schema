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

use PSX\Schema\Format;
use PSX\Schema\Generator\Normalizer\NormalizerInterface;
use PSX\Schema\Generator\Type\GeneratorInterface;
use PSX\Schema\Type\ArrayDefinitionType;
use PSX\Schema\Type\DefinitionTypeAbstract;
use PSX\Schema\Type\MapDefinitionType;
use PSX\Schema\Type\ReferencePropertyType;
use PSX\Schema\Type\Factory\PropertyTypeFactory;
use PSX\Schema\Type\StringPropertyType;
use PSX\Schema\Type\StructDefinitionType;
use PSX\Schema\TypeUtil;

/**
 * Rust
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class Rust extends CodeGeneratorAbstract
{
    use DiscriminatorTrait;

    public function getFileName(string $file): string
    {
        return $file . '.rs';
    }

    protected function newTypeGenerator(array $mapping): GeneratorInterface
    {
        return new Type\Rust($mapping, $this->normalizer);
    }

    protected function newNormalizer(): NormalizerInterface
    {
        return new Normalizer\Rust();
    }

    protected function supportsExtends(): bool
    {
        return false;
    }

    protected function writeStruct(Code\Name $name, array $properties, ?string $extends, ?array $generics, ?array $templates, StructDefinitionType $origin): string
    {
        $variants = $this->getUnionVariants($origin);
        if (!empty($variants)) {
            return $this->writeUnion($name, $variants, (string) $origin->getDiscriminator());
        }

        [$discriminator, $value] = $this->getUnionMembership($name->getRaw());
        if ($discriminator !== null) {
            // the discriminator is written by serde
            $properties = array_values(array_filter($properties, fn(Code\Property $property) => $property->getName()->getRaw() !== $discriminator));
        }

        $code = '#[derive(Debug, Clone, Default, Serialize, Deserialize)]' . "\n";
        $generic = !empty($generics) && empty($templates) ? '<' . implode(', ', $generics) . '>' : '';

        // in case all names follow the camel case convention we need only one attribute for the complete struct
        $camelCase = $this->isCamelCase($properties);
        if ($camelCase) {
            $code.= '#[serde(rename_all = "camelCase")]' . "\n";
        }

        if ($discriminator !== null) {
            $code.= '#[serde(tag = "' . $discriminator . '", rename = "' . $value . '")]' . "\n";
        }

        $code.= 'pub struct ' . $name->getClass() . $generic . ' {' . "\n";

        $fields = [];
        foreach ($properties as $property) {
            /** @var Code\Property $property */
            $type = $property->getType();
            $fieldName = $property->getName()->getProperty();

            // a recursive type needs an indirection otherwise it would have an infinite size
            $origin = $property->getOrigin();
            if ($origin instanceof ReferencePropertyType && $this->isReachable($origin, $name->getClass())) {
                $type = 'Box<' . $type . '>';
            }

            $attributes = [];
            if (!$camelCase && $property->getName()->getRaw() !== $fieldName) {
                $attributes[] = 'rename = "' . $property->getName()->getRaw() . '"';
            }

            if ($property->isNullable() !== false) {
                $type = 'Option<' . $type . '>';

                // omit empty values
                $attributes[] = 'skip_serializing_if = "Option::is_none"';
            }

            $field = '';
            $comment = (string) $property->getComment();
            if ($comment !== '') {
                $field.= $this->indent . '/// ' . str_replace("\n", "\n" . $this->indent . '/// ', trim($comment)) . "\n";
            }

            if ($property->isDeprecated() === true) {
                $field.= $this->indent . '#[deprecated]' . "\n";
            }

            if ($attributes !== []) {
                $field.= $this->indent . '#[serde(' . implode(', ', $attributes) . ')]' . "\n";
            }

            $fields[] = $field . $this->indent . 'pub ' . $fieldName . ': ' . $type . ',' . "\n";
        }

        $code.= implode("\n", $fields);
        $code.= '}' . "\n";

        return $code;
    }

    /**
     * The variants write the discriminator value by themselves, so the enum is untagged for serialization, to decode a
     * value we select the variant based on the discriminator
     *
     * @param array<string, string> $variants
     */
    private function writeUnion(Code\Name $name, array $variants, string $discriminator): string
    {
        $union = $name->getClass();
        $classes = [];
        foreach ($variants as $variant => $value) {
            $classes[$this->normalizer->class($variant)] = $value;
        }

        $first = (string) array_key_first($classes);

        $code = '#[derive(Debug, Clone, Serialize)]' . "\n";
        $code.= '#[serde(untagged)]' . "\n";
        $code.= 'pub enum ' . $union . ' {' . "\n";
        foreach ($classes as $class => $value) {
            $code.= $this->indent . $class . '(' . $class . '),' . "\n";
        }
        $code.= '}' . "\n";
        $code.= "\n";
        $code.= 'impl Default for ' . $union . ' {' . "\n";
        $code.= '    fn default() -> Self {' . "\n";
        $code.= '        ' . $union . '::' . $first . '(' . $first . '::default())' . "\n";
        $code.= '    }' . "\n";
        $code.= '}' . "\n";
        $code.= "\n";
        $code.= 'impl<\'de> Deserialize<\'de> for ' . $union . ' {' . "\n";
        $code.= '    fn deserialize<D: serde::Deserializer<\'de>>(deserializer: D) -> Result<Self, D::Error> {' . "\n";
        $code.= '        let value = serde_json::Value::deserialize(deserializer)?;' . "\n";
        $code.= '        match value.get("' . $discriminator . '").and_then(serde_json::Value::as_str) {' . "\n";
        foreach ($classes as $class => $value) {
            $code.= '            Some("' . $value . '") => serde_json::from_value(value).map(' . $union . '::' . $class . '),' . "\n";
        }
        $code.= '            _ => return Err(serde::de::Error::custom("unknown ' . $discriminator . ' of ' . $union . '")),' . "\n";
        $code.= '        }' . "\n";
        $code.= '        .map_err(serde::de::Error::custom)' . "\n";
        $code.= '    }' . "\n";
        $code.= '}' . "\n";

        return $code;
    }

    protected function writeMap(Code\Name $name, string $type, MapDefinitionType $origin): string
    {
        return 'pub type ' . $name->getClass() . ' = std::collections::HashMap<String, ' . $type . '>;' . "\n";
    }

    protected function writeArray(Code\Name $name, string $type, ArrayDefinitionType $origin): string
    {
        return 'pub type ' . $name->getClass() . ' = Vec<' . $type . '>;' . "\n";
    }

    protected function writeHeader(DefinitionTypeAbstract $origin, Code\Name $className): string
    {
        $code = '';

        if (!empty($this->namespace)) {
            $code.= 'mod ' . $this->namespace . ';' . "\n";
            $code.= "\n";
        }

        $imports = $this->getImports($origin, $className);
        if (!empty($imports)) {
            $code.= implode("\n", $imports);
            $code.= "\n";
        }

        $comment = $origin->getDescription();
        if (!empty($comment)) {
            $code.= "\n";
            // every line of a multiline description must be a comment
            $code.= '/// ' . str_replace("\n", "\n/// ", $comment);
        }

        return $code;
    }

    /**
     * Checks whether serde would produce all names with the rename_all camelCase rule, in this case at least one name
     * must differ from the field name otherwise we dont need a rule at all
     *
     * @param list<Code\Property> $properties
     */
    private function isCamelCase(array $properties): bool
    {
        $required = false;
        foreach ($properties as $property) {
            $fieldName = $property->getName()->getProperty();
            $camelCase = lcfirst(str_replace('_', '', ucwords($fieldName, '_')));
            if ($property->getName()->getRaw() !== $camelCase) {
                return false;
            }

            $required = $required || $camelCase !== $fieldName;
        }

        return $required;
    }

    /**
     * Checks whether the provided type is directly contained at the referenced type
     */
    private function isReachable(ReferencePropertyType $reference, string $className, array &$visited = []): bool
    {
        $target = (string) $reference->getTarget();
        [$ns, $name] = TypeUtil::split($target);
        if ($this->normalizer->class($name) === $className) {
            return true;
        }

        if (isset($visited[$target]) || !$this->definitions->hasType($target)) {
            return false;
        }

        $visited[$target] = true;

        $type = $this->definitions->getType($target);

        // a union contains all of its variants
        if ($type instanceof StructDefinitionType) {
            $variants = $this->getUnionVariants($type);
            foreach (array_keys($variants) as $variant) {
                $property = PropertyTypeFactory::getReference($variant);
                if ($this->isReachable($property, $className, $visited)) {
                    return true;
                }
            }

            if (!empty($variants)) {
                return false;
            }
        }

        while ($type instanceof StructDefinitionType) {
            foreach ($type->getProperties() ?? [] as $property) {
                if ($property instanceof ReferencePropertyType && $this->isReachable($property, $className, $visited)) {
                    return true;
                }
            }

            $parent = $type->getParent()?->getTarget();
            $type = !empty($parent) ? $this->definitions->getType($parent) : null;
        }

        return false;
    }

    private function getImports(DefinitionTypeAbstract $origin, Code\Name $className): array
    {
        $imports = [];

        // a union only references its variants
        $variants = $origin instanceof StructDefinitionType ? $this->getUnionVariants($origin) : [];
        $refs = !empty($variants) ? array_keys($variants) : TypeUtil::findRefs($origin);

        // the properties of the parent are merged into the struct, so we need the parent only if a property uses it
        $parent = $origin instanceof StructDefinitionType ? $origin->getParent()?->getTarget() : null;
        if (!empty($parent)) {
            // the refs contain the namespace, so the parent must be qualified in the same way
            $parent = implode(':', TypeUtil::split($parent));
            $struct = new StructDefinitionType();
            $struct->setProperties($origin->getProperties() ?? []);
            if (!in_array($parent, TypeUtil::findRefs($struct), true)) {
                $refs = array_values(array_diff($refs, [$parent]));
            }
        }
        foreach ($refs as $ref) {
            [$ns, $name] = TypeUtil::split($ref);
            if ($this->normalizer->class($name) === $className->getClass()) {
                // we dont need to include the same class
                continue;
            }

            $imports[] = 'use crate::' . $this->normalizer->file($name) . '::' . $this->normalizer->class($name) . ';';
        }

        // sorted like rustfmt would do it
        sort($imports);

        if ($origin instanceof StructDefinitionType) {
            $imports[] = 'use serde::{Deserialize, Serialize};';
        }

        return $imports;
    }
}
