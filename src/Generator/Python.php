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
use PSX\Schema\SchemaInterface;
use PSX\Schema\Exception\GeneratorException;
use PSX\Schema\Format;
use PSX\Schema\Generator\Normalizer\NormalizerInterface;
use PSX\Schema\Generator\Type\GeneratorInterface;
use PSX\Schema\Type\ArrayDefinitionType;
use PSX\Schema\Type\ArrayPropertyType;
use PSX\Schema\Type\CollectionPropertyType;
use PSX\Schema\Type\DefinitionTypeAbstract;
use PSX\Schema\Type\MapDefinitionType;
use PSX\Schema\Type\MapPropertyType;
use PSX\Schema\Type\PropertyTypeAbstract;
use PSX\Schema\Type\ReferencePropertyType;
use PSX\Schema\Type\StringPropertyType;
use PSX\Schema\Type\StructDefinitionType;
use PSX\Schema\TypeUtil;

/**
 * Python
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class Python extends CodeGeneratorAbstract
{
    use DiscriminatorTrait;

    public function generate(SchemaInterface $schema): Code\Chunks|string
    {
        $chunks = parent::generate($schema);
        if ($chunks instanceof Code\Chunks && $this->hasDeferredImports($chunks)) {
            $chunks->append('__init__', $this->writeInit($chunks));
        }

        return $chunks;
    }

    public function getFileName(string $file): string
    {
        return $file . '.py';
    }

    protected function newTypeGenerator(array $mapping): GeneratorInterface
    {
        return new Type\Python($mapping, $this->normalizer);
    }

    protected function newNormalizer(): NormalizerInterface
    {
        return new Normalizer\Python();
    }

    protected function writeStruct(Code\Name $name, array $properties, ?string $extends, ?array $generics, ?array $templates, StructDefinitionType $origin): string
    {
        $code = '';
        if (!empty($generics)) {
            foreach ($generics as $type) {
                $code.= $type . ' = TypeVar("' . $type . '")' . "\n";
            }
        }

        $code.= 'class ' . $name->getClass();

        $parts = [];
        if (!empty($extends)) {
            if (!empty($templates)) {
                $extends.= $this->generator->getGenericDefinition($templates);
            }
            $parts[] = $extends;
        } else {
            $parts[] = 'BaseModel';
        }

        if (!empty($generics)) {
            $parts[] = 'Generic[' . implode(', ', $generics) . ']';
        }

        $code.= '(' . implode(', ', $parts) . '):' . "\n";

        // allows to create an object also by using the property names instead of the alias
        if (empty($extends)) {
            $code.= $this->indent . 'model_config = ConfigDict(populate_by_name=True)' . "\n";
        }

        [$parentMapping, $parentDiscriminator] = $this->getDiscriminatorByParent($origin);
        if (isset($parentMapping[$name->getRaw()])) {
            $discriminatorProperty = $this->normalizer->property($parentDiscriminator);

            $code.= $this->indent . $discriminatorProperty . ': Literal["' . $parentMapping[$name->getRaw()] . '"] = Field(alias="' . $parentDiscriminator . '")' . "\n";
        }

        $originDiscriminator = $origin->getDiscriminator();
        $hasBody = empty($extends) || isset($parentMapping[$name->getRaw()]);

        foreach ($properties as $property) {
            /** @var Code\Property $property */
            if ($property->getName()->getRaw() === $parentDiscriminator) {
                // skip discriminated union properties
                continue;
            }

            $isDiscriminatorProperty = $property->getName()->getRaw() === $originDiscriminator;

            [$unionType, $discriminator] = $this->buildDiscriminatorUnion($property);
            if (!empty($unionType)) {
                $type = $unionType;
            } else {
                $type = $property->getType();
            }

            if ($property->isNullable() !== false && !$isDiscriminatorProperty && empty($discriminator)) {
                $type = 'Optional[' . $type . ']';
            }

            $deprecated = '';
            if ($property->isDeprecated() === true) {
                $deprecated = ', deprecated=True';
            }

            $default = '';
            $defaultValue = $property->getDefault();

            if ($isDiscriminatorProperty || !empty($discriminator)) {
                $default = '';
            } elseif ($defaultValue !== null) {
                $default = 'default="' . addcslashes($defaultValue, '"\\') . '", ';
            } elseif ($property->isNullable() !== false) {
                $default = 'default=None, ';
            }

            $hasBody = true;
            $code.= $this->indent . $property->getName()->getProperty() . ': ' . $type . ' = Field(' . $default . 'alias="' . $property->getName()->getRaw() . '"' . $deprecated . ')' . "\n";
        }

        if (!$hasBody) {
            $code.= $this->indent . 'pass' . "\n";
        }

        $code.= "\n";

        return $code;
    }

    protected function writeMap(Code\Name $name, string $type, MapDefinitionType $origin): string
    {
        $code = 'class ' . $name->getClass() . '(UserDict[str, ' . $type . ']):' . "\n";
        $code.= '    @classmethod' . "\n";
        $code.= '    def __get_pydantic_core_schema__(cls, source_type: Any, handler: GetCoreSchemaHandler) -> CoreSchema:' . "\n";
        $code.= '        return core_schema.dict_schema(handler.generate_schema(str), handler.generate_schema(' . $type . '))' . "\n";
        $code.= "\n";

        return $code;
    }

    protected function writeArray(Code\Name $name, string $type, ArrayDefinitionType $origin): string
    {
        $code = 'class ' . $name->getClass() . '(UserList[' . $type . ']):' . "\n";
        $code.= '    @classmethod' . "\n";
        $code.= '    def __get_pydantic_core_schema__(cls, source_type: Any, handler: GetCoreSchemaHandler) -> CoreSchema:' . "\n";
        $code.= '        return core_schema.list_schema(handler.generate_schema(' . $type . '))' . "\n";
        $code.= "\n";

        return $code;
    }

    protected function writeHeader(DefinitionTypeAbstract $origin, Code\Name $className): string
    {
        $code = '';

        $imports = $this->getImports($origin, $className);
        if (!empty($imports)) {
            $code.= implode("\n", $imports);
            $code.= "\n";
            $code.= "\n";
        }

        $comment = $origin->getDescription();
        if (!empty($comment)) {
            $code.= "\n";
            // every line of a multiline description must be a comment
            $code.= '# ' . str_replace("\n", "\n# ", $comment);
        }

        return $code;
    }

    private function getImports(DefinitionTypeAbstract $origin, Code\Name $className): array
    {
        $imports = [];

        $imports[] = 'from __future__ import annotations';
        $imports[] = 'from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag';
        $imports[] = 'from pydantic_core import CoreSchema, core_schema';
        $imports[] = 'from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING';

        if ($origin instanceof MapDefinitionType) {
            $imports[] = 'from collections import UserDict';
        } elseif ($origin instanceof ArrayDefinitionType) {
            $imports[] = 'from collections import UserList';
        }

        if (TypeUtil::contains($origin, StringPropertyType::class, Format::DATE)) {
            $imports[] = 'import datetime';
        } elseif (TypeUtil::contains($origin, StringPropertyType::class, Format::TIME)) {
            $imports[] = 'import datetime';
        } elseif (TypeUtil::contains($origin, StringPropertyType::class, Format::DATETIME)) {
            $imports[] = 'import datetime';
        }

        $refs = TypeUtil::findRefs($origin, true);
        foreach ($refs as $ref) {
            [$ns, $name] = TypeUtil::split($ref);

            $typeName = $this->normalizer->class($name);
            if ($typeName === $className->getClass()) {
                // we dont need to include the same class
                continue;
            }

            if ($ns !== DefinitionsInterface::SELF_NAMESPACE && isset($this->mapping[$ns])) {
                $imports[] = 'from ' . $this->mapping[$ns] . ' import ' . $this->normalizer->class($name);
            } else {
                $imports[] = 'from .' . $this->normalizer->file($name) . ' import ' . $this->normalizer->class($name);
            }
        }

        // sub types of a discriminated union can import this class so we must not import them at runtime
        $deferred = array_unique($this->buildDiscriminatorImports($origin, $className));
        $imports = array_values(array_diff(array_unique($imports), $deferred));

        if (!empty($deferred)) {
            $imports[] = '';
            $imports[] = 'if TYPE_CHECKING:';
            foreach ($deferred as $import) {
                $imports[] = $this->indent . $import;
            }
        }

        return $imports;
    }

    private function hasDeferredImports(Code\Chunks $chunks): bool
    {
        foreach ($chunks->getChunks() as $chunk) {
            if (is_string($chunk) && str_contains($chunk, 'if TYPE_CHECKING:')) {
                return true;
            }
        }

        return false;
    }

    private function writeInit(Code\Chunks $chunks): string
    {
        $code = 'from pydantic import BaseModel' . "\n";
        foreach ($chunks->getChunks() as $identifier => $chunk) {
            if (is_string($chunk) && preg_match('/^class (\w+)/m', $chunk, $matches)) {
                $code.= 'from .' . $identifier . ' import ' . $matches[1] . "\n";
            }
        }

        $code.= "\n";
        $code.= '# resolve all types which could not be imported at the module because of circular imports' . "\n";
        $code.= '_types = {name: value for name, value in list(globals().items()) if isinstance(value, type)}' . "\n";
        $code.= 'for _type in _types.values():' . "\n";
        $code.= $this->indent . 'if _type is not BaseModel and issubclass(_type, BaseModel):' . "\n";
        $code.= $this->indent . $this->indent . '_type.model_rebuild(_types_namespace=_types)' . "\n";

        return $code;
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

            $subTypes[] = '"' . $this->normalizer->class($name) . '"';
        }

        $unionType = 'Annotated[Union[' . implode(', ', $subTypes) . '], Field(discriminator="' . $discriminator . '")]';

        if ($property->getOrigin() instanceof ArrayPropertyType) {
            return ['List[' . $unionType . ']', $discriminator];
        } elseif ($property->getOrigin() instanceof MapPropertyType) {
            return ['Dict[str, ' . $unionType . ']', $discriminator];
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

                $imports[] = 'from .' . $this->normalizer->file($name) . ' import ' . $this->normalizer->class($name);
            }
        }

        return $imports;
    }
}
