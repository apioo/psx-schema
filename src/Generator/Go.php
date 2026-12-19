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

use PSX\Schema\DefinitionsInterface;
use PSX\Schema\Exception\GeneratorException;
use PSX\Schema\Generator\Normalizer\NormalizerInterface;
use PSX\Schema\Generator\Type\GeneratorInterface;
use PSX\Schema\Type\ArrayDefinitionType;
use PSX\Schema\Type\DefinitionTypeAbstract;
use PSX\Schema\Type\MapDefinitionType;
use PSX\Schema\Type\ReferencePropertyType;
use PSX\Schema\Type\ScalarPropertyType;
use PSX\Schema\Type\StructDefinitionType;
use PSX\Schema\TypeUtil;

/**
 * Go
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class Go extends CodeGeneratorAbstract
{
    use DiscriminatorTrait;

    public function getFileName(string $file): string
    {
        if (str_ends_with($file, '_test')) {
            // in case the file ends with _test we rename it to _test_ so that go does not interpret this file as test
            $file .= '_';
        }

        return $file . '.go';
    }

    protected function newTypeGenerator(array $mapping): GeneratorInterface
    {
        return new Type\Go($mapping, $this->normalizer);
    }

    protected function newNormalizer(): NormalizerInterface
    {
        return new Normalizer\Go();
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

        $generic = '';
        if (!empty($generics) && empty($templates)) {
            $types = [];
            foreach ($generics as $type) {
                $types[] = $type . ' any';
            }
            $generic = '[' . implode(', ', $types) . ']';
        }

        $code = 'type ' . $name->getClass() . $generic . ' struct {' . "\n";

        foreach ($properties as $property) {
            /** @var Code\Property $property */
            // the discriminator is written by the marshal method
            if ($property->getName()->getRaw() === $discriminator) {
                continue;
            }

            $origin = $property->getOrigin();
            $optional = $property->isNullable() !== false;

            // use a pointer for optional values so that we can distinguish between a missing and a zero value
            $ref = '';
            if ($origin instanceof ReferencePropertyType || ($optional && $origin instanceof ScalarPropertyType)) {
                $ref = '*';
            }

            $omitEmpty = $optional ? ',omitempty' : '';

            $code.= $this->indent . $property->getName()->getProperty() . ' ' . $ref . $property->getType() . ' `json:"' . $property->getName()->getRaw() . $omitEmpty . '"`' . "\n";
        }

        $code.= '}' . "\n";

        if ($discriminator !== null) {
            $code.= $this->writeVariantMarshal($name->getClass(), $discriminator, (string) $value);
        }

        return $code;
    }

    /**
     * Go has no union types, so we create an interface which is implemented by every variant and a struct which holds
     * the value, the struct is needed to decode the value based on the discriminator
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

        $code = '// ' . $union . 'Variant is implemented by ' . implode(', ', array_keys($classes)) . "\n";
        $code.= 'type ' . $union . 'Variant interface {' . "\n";
        $code.= "\t" . 'is' . $union . '()' . "\n";
        $code.= '}' . "\n";
        $code.= "\n";

        foreach ($classes as $class => $value) {
            $code.= 'func (' . $class . ') is' . $union . '() {}' . "\n";
        }

        $code.= "\n";
        $code.= '// ' . $union . ' is a discriminated union, use a type switch on the value to access the variant' . "\n";
        $code.= 'type ' . $union . ' struct {' . "\n";
        $code.= "\t" . 'Value ' . $union . 'Variant' . "\n";
        $code.= '}' . "\n";
        $code.= "\n";
        $code.= 'func (u ' . $union . ') MarshalJSON() ([]byte, error) {' . "\n";
        $code.= "\t" . 'return json.Marshal(u.Value)' . "\n";
        $code.= '}' . "\n";
        $code.= "\n";
        $code.= 'func (u *' . $union . ') UnmarshalJSON(data []byte) error {' . "\n";
        $code.= "\t" . 'var head struct {' . "\n";
        $code.= "\t\t" . 'Discriminator string `json:"' . $discriminator . '"`' . "\n";
        $code.= "\t" . '}' . "\n";
        $code.= "\t" . 'if err := json.Unmarshal(data, &head); err != nil {' . "\n";
        $code.= "\t\t" . 'return err' . "\n";
        $code.= "\t" . '}' . "\n";
        $code.= "\n";
        $code.= "\t" . 'switch head.Discriminator {' . "\n";
        foreach ($classes as $class => $value) {
            $code.= "\t" . 'case "' . $value . '":' . "\n";
            $code.= "\t\t" . 'var value ' . $class . "\n";
            $code.= "\t\t" . 'err := json.Unmarshal(data, &value)' . "\n";
            $code.= "\t\t" . 'u.Value = value' . "\n";
            $code.= "\t\t" . 'return err' . "\n";
        }
        $code.= "\t" . '}' . "\n";
        $code.= "\n";
        $code.= "\t" . 'return fmt.Errorf("unknown ' . $discriminator . ' of ' . $union . ': %q", head.Discriminator)' . "\n";
        $code.= '}' . "\n";

        return $code;
    }

    private function writeVariantMarshal(string $class, string $discriminator, string $value): string
    {
        $code = "\n";
        $code.= 'func (v ' . $class . ') MarshalJSON() ([]byte, error) {' . "\n";
        $code.= "\t" . 'type alias ' . $class . "\n";
        $code.= "\t" . 'return json.Marshal(struct {' . "\n";
        $code.= "\t\t" . 'Discriminator string `json:"' . $discriminator . '"`' . "\n";
        $code.= "\t\t" . 'alias' . "\n";
        $code.= "\t" . '}{"' . $value . '", alias(v)})' . "\n";
        $code.= '}' . "\n";

        return $code;
    }

    protected function writeMap(Code\Name $name, string $type, MapDefinitionType $origin): string
    {
        return 'type ' . $name->getClass() . ' = map[string]' . $type . "\n";
    }

    protected function writeArray(Code\Name $name, string $type, ArrayDefinitionType $origin): string
    {
        return 'type ' . $name->getClass() . ' = []' . $type . "\n";
    }

    protected function writeHeader(DefinitionTypeAbstract $origin, Code\Name $className): string
    {
        $code = '';

        if (!empty($this->namespace)) {
            $code.= 'package ' . $this->namespace . "\n";
        }

        $imports = $this->getImports($origin, $className);
        if (!empty($imports)) {
            $code.= "\n";
            $code.= implode("\n", $imports);
            $code.= "\n";
        }

        $comment = $origin->getDescription();
        if (!empty($comment)) {
            $code.= "\n";
            // every line of a multiline description must be a comment
            $code.= '// ' . str_replace("\n", "\n// ", $comment);
        }

        return $code;
    }

    private function getImports(DefinitionTypeAbstract $origin, Code\Name $className): array
    {
        $imports = [];
        $refs = TypeUtil::findRefs($origin);

        if ($origin instanceof StructDefinitionType) {
            if (!empty($this->getUnionVariants($origin))) {
                // the variants are located in the same package
                return ['import (' . "\n\t" . '"encoding/json"' . "\n\t" . '"fmt"' . "\n" . ')'];
            }

            if ($this->getUnionMembership($className->getRaw())[0] !== null) {
                $imports[] = 'import (' . "\n\t" . '"encoding/json"' . "\n" . ')';
            }
        }

        $namespaces = [];
        foreach ($refs as $ref) {
            [$ns, $name] = TypeUtil::split($ref);

            $typeName = $this->normalizer->class($name);
            if ($typeName === $className->getClass()) {
                // we dont need to include the same class
                continue;
            }

            if ($ns !== DefinitionsInterface::SELF_NAMESPACE && $this->mapping[$ns]) {
                $namespaces[$ns] = 'import "' . $this->mapping[$ns] . '"';
            }
        }

        return array_merge($imports, array_values($namespaces));
    }
}
