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
use PSX\Schema\Type\ArrayPropertyType;
use PSX\Schema\Type\DefinitionTypeAbstract;
use PSX\Schema\Type\MapDefinitionType;
use PSX\Schema\Type\MapPropertyType;
use PSX\Schema\Type\ReferencePropertyType;
use PSX\Schema\Type\StructDefinitionType;
use PSX\Schema\TypeUtil;

/**
 * TypeScript
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class TypeScript extends CodeGeneratorAbstract
{
    use DiscriminatorTrait;

    private bool $typeAlias;

    public function __construct(?Config $config = null)
    {
        parent::__construct($config);

        $this->typeAlias = (bool) ($config?->get('type_alias') ?? false);
    }

    public function getFileName(string $file): string
    {
        return $file . '.ts';
    }

    protected function newTypeGenerator(array $mapping): GeneratorInterface
    {
        return new Type\TypeScript($mapping, $this->normalizer);
    }

    protected function newNormalizer(): NormalizerInterface
    {
        return new Normalizer\TypeScript();
    }

    protected function writeStruct(Code\Name $name, array $properties, ?string $extends, ?array $generics, ?array $templates, StructDefinitionType $origin): string
    {
        $separator = $this->typeAlias ? ';' : '';
        $body = '';

        [$parentMapping, $parentDiscriminator] = $this->getDiscriminatorByParent($origin);
        if (isset($parentMapping[$name->getRaw()])) {
            $discriminatorProperty = $this->normalizer->property($parentDiscriminator);

            $body .= $this->indent . $discriminatorProperty . ': "' . $parentMapping[$name->getRaw()] . '"' . $separator . "\n";
        }

        $reservedClassNames = ['Array', 'Record'];
        $isReservedClassName = in_array($name->getClass(), $reservedClassNames);

        foreach ($properties as $property) {
            /** @var Code\Property $property */
            if ($property->getName()->getRaw() === $parentDiscriminator) {
                // skip discriminated union properties
                continue;
            }

            // we must use the raw property name since in typescript we dont have a JsonGetter annotation like in Java
            // where we can describe a different JSON key so we must use the original name
            $propertyName = $property->getName()->getRaw();
            if ($this->needsQuoting($propertyName)) {
                $propertyName = '"' . $propertyName . '"';
            }

            [$unionType, $discriminator] = $this->buildDiscriminatorUnion($property);
            if (!empty($unionType)) {
                $type = $unionType;
            } else {
                $type = $property->getType();
                if ($isReservedClassName) {
                    $type = $this->appendGlobalThis($type, $reservedClassNames);
                }
            }

            $nullable = $property->isNullable() === false ? '' : '?';
            $body .= $this->indent . $propertyName . $nullable . ': ' . $type . $separator . "\n";
        }

        $signature = $name->getClass();
        if (!empty($generics)) {
            $signature .= $this->generator->getGenericDefinition($generics);
        }

        $parent = null;
        if (!in_array($extends, [null, ''], true)) {
            $parent = $extends;
            if (is_array($templates) && $templates !== []) {
                $parent .= $this->generator->getGenericDefinition($templates);
            }
        }

        if (!$this->typeAlias) {
            $code = 'export interface ' . $signature;
            if ($parent !== null) {
                $code .= ' extends ' . $parent;
            }

            return $code . ' {' . "\n" . $body . '}' . "\n";
        }

        $code = 'export type ' . $signature . ' = ';
        if ($parent !== null) {
            $code.= $parent;
            if ($body === '') {
                return $code . ';' . "\n";
            }

            $code.= ' & ';
        }

        return $code . '{' . "\n" . $body . '};' . "\n";
    }

    protected function writeMap(Code\Name $name, string $type, MapDefinitionType $origin): string
    {
        if ($this->typeAlias) {
            return 'export type ' . $name->getClass() . ' = Record<string, ' . $type . '>;' . "\n";
        }

        $code ='export interface ' . $name->getClass() . ' extends Record<string, ' . $type . '> {' . "\n";
        $code.= '}' . "\n";

        return $code;
    }

    protected function writeHeader(DefinitionTypeAbstract $origin, Code\Name $className): string
    {
        $code = '';

        $imports = $this->getImports($origin, $className);
        if (!empty($imports)) {
            $code.= implode("\n", $imports);
            $code.= "\n";
        }

        $comment = $origin->getDescription();
        if (!empty($comment)) {
            if (!empty($imports)) {
                $code.= "\n";
            }

            $code.= '/**' . "\n";
            // the comment must not be closed by the description
            $code.= ' * ' . str_replace(["\r", '*/', "\n"], ['', '*\\/', "\n * "], $comment) . "\n";
            $code.= ' */';
        }

        return $code;
    }

    private function getImports(DefinitionTypeAbstract $origin, Code\Name $className): array
    {
        $imports = [];
        $refs = TypeUtil::findRefs($origin);
        foreach ($refs as $ref) {
            [$ns, $name] = TypeUtil::split($ref);

            $typeName = $this->normalizer->class($name);
            if ($typeName === $className->getClass()) {
                // we dont need to include the same class
                continue;
            }

            if ($ns !== DefinitionsInterface::SELF_NAMESPACE && isset($this->mapping[$ns])) {
                $from = str_replace('{type}', $this->normalizer->import($name), $this->mapping[$ns]);

                $imports[] = 'import type {' . $typeName . '} from "' . $from . '";';
            } else {
                $imports[] = 'import type {' . $typeName . '} from "./' . $this->normalizer->import($name) . '";';
            }
        }

        return array_unique(array_merge($imports, $this->buildDiscriminatorImports($origin, $className)));
    }

    private function needsQuoting(string $propertyName): bool
    {
        return !preg_match('/^[a-zA-Z0-9$_]+$/', $propertyName);
    }

    private function appendGlobalThis(string $type, array $reservedNames): string
    {
        foreach ($reservedNames as $reservedName) {
            if (str_starts_with($type, $reservedName)) {
                return 'globalThis.' . $type;
            }
        }

        return $type;
    }

    private function buildDiscriminatorUnion(Code\Property $property): array
    {
        [$mapping, $discriminator] = $this->getDiscriminatorByProperty($property->getOrigin());
        if (empty($discriminator)) {
            return [null, null];
        }

        $subTypes = [];
        foreach ($mapping as $class => $value) {
            [$ns, $name] = TypeUtil::split($class);

            $subTypes[] = $this->normalizer->class($name);
        }

        $unionType = implode('|', $subTypes);

        if ($property->getOrigin() instanceof ArrayPropertyType) {
            return ['Array<' . $unionType . '>', $discriminator];
        } elseif ($property->getOrigin() instanceof MapPropertyType) {
            return ['Record<string, ' . $unionType . '>', $discriminator];
        } else {
            return [$unionType, $discriminator];
        }
    }

    private function buildDiscriminatorImports(DefinitionTypeAbstract $origin, Code\Name $className): array
    {
        if (!$origin instanceof StructDefinitionType) {
            return [];
        }

        $properties = $origin->getProperties();
        if (empty($properties)) {
            return [];
        }

        $imports = [];
        foreach ($origin->getProperties() as $property) {
            [$mapping] = $this->getDiscriminatorByProperty($property);
            if (!is_array($mapping)) {
                continue;
            }

            foreach ($mapping as $class => $value) {
                [$ns, $name] = TypeUtil::split($class);

                $typeName = $this->normalizer->class($name);
                if ($typeName === $className->getClass()) {
                    // we dont need to include the same class
                    continue;
                }

                if ($ns !== DefinitionsInterface::SELF_NAMESPACE && isset($this->mapping[$ns])) {
                    $from = str_replace('{type}', $this->normalizer->import($name), $this->mapping[$ns]);

                    $imports[] = 'import type {' . $typeName . '} from "' . $from . '";';
                } else {
                    $imports[] = 'import type {' . $typeName . '} from "./' . $this->normalizer->import($name) . '";';
                }
            }
        }

        return $imports;
    }
}
