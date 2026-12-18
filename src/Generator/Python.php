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
use PSX\Schema\Format;
use PSX\Schema\Generator\Normalizer\NormalizerInterface;
use PSX\Schema\Generator\Type\GeneratorInterface;
use PSX\Schema\SchemaInterface;
use PSX\Schema\Type\ArrayDefinitionType;
use PSX\Schema\Type\ArrayPropertyType;
use PSX\Schema\Type\DefinitionTypeAbstract;
use PSX\Schema\Type\MapDefinitionType;
use PSX\Schema\Type\MapPropertyType;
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

    /**
     * The max line width of the black code formatter
     */
    private const MAX_WIDTH = 88;

    public function generate(SchemaInterface $schema): Code\Chunks|string
    {
        $chunks = parent::generate($schema);
        if ($chunks instanceof Code\Chunks) {
            foreach ($chunks->getChunks() as $identifier => $chunk) {
                if (is_string($chunk)) {
                    $chunks->append($identifier, $this->optimizeImports($chunk));
                }
            }
        }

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
            $code.= "\n\n";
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

            $arguments = $discriminatorProperty === $parentDiscriminator ? [] : ['alias="' . $parentDiscriminator . '"'];
            $code.= $this->writeField($discriminatorProperty, 'Literal["' . $parentMapping[$name->getRaw()] . '"]', null, $arguments);
        }

        $originDiscriminator = $origin->getDiscriminator();
        $hasBody = empty($extends) || isset($parentMapping[$name->getRaw()]);

        $names = array_map(fn(Code\Property $property) => $property->getName()->getProperty(), $properties);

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

            // use the builtin generic types
            foreach (['List' => 'list', 'Dict' => 'dict'] as $alias => $builtin) {
                if (!in_array($builtin, $names, true)) {
                    $type = (string) preg_replace('/(?<![\w."])' . $alias . '\[/', $builtin . '[', $type);
                }
            }

            if ($property->isNullable() !== false && !$isDiscriminatorProperty && empty($discriminator)) {
                $type.= ' | None';
            }

            $default = null;
            $defaultValue = $property->getDefault();
            if (!$isDiscriminatorProperty && empty($discriminator)) {
                if ($defaultValue !== null) {
                    $default = '"' . addcslashes($defaultValue, '"\\') . '"';
                } elseif ($property->isNullable() !== false) {
                    $default = 'None';
                }
            }

            // an alias is only needed in case the name differs
            $fieldName = $property->getName()->getProperty();
            $arguments = [];
            if ($property->getName()->getRaw() !== $fieldName) {
                $arguments[] = 'alias="' . $property->getName()->getRaw() . '"';
            }

            if ($property->isDeprecated() === true) {
                $arguments[] = 'deprecated=True';
            }

            $hasBody = true;
            $code.= $this->writeField($fieldName, $type, $default, $arguments);
        }

        if (!$hasBody) {
            $code.= $this->indent . 'pass' . "\n";
        }

        $code.= "\n";

        return $code;
    }

    /**
     * @param list<string> $arguments
     */
    private function writeField(string $name, string $type, ?string $default, array $arguments): string
    {
        $line = $this->indent . $name . ': ' . $type;
        if ($arguments === []) {
            return $line . ($default === null ? '' : ' = ' . $default) . "\n";
        }

        if ($default !== null) {
            array_unshift($arguments, 'default=' . $default);
        }

        $code = $line . ' = Field(' . implode(', ', $arguments) . ')';
        if (strlen($code) <= self::MAX_WIDTH) {
            return $code . "\n";
        }

        $inner = $this->indent . $this->indent . implode(', ', $arguments);
        if (strlen($inner) > self::MAX_WIDTH) {
            $inner = implode("\n", array_map(fn(string $argument) => $this->indent . $this->indent . $argument . ',', $arguments));
        }

        return $line . ' = Field(' . "\n" . $inner . "\n" . $this->indent . ')' . "\n";
    }

    protected function writeMap(Code\Name $name, string $type, MapDefinitionType $origin): string
    {
        $code = 'class ' . $name->getClass() . '(UserDict[str, ' . $type . ']):' . "\n";
        $code.= $this->writeCoreSchema('core_schema.dict_schema(', ['handler.generate_schema(str)', 'handler.generate_schema(' . $type . ')']);

        return $code;
    }

    protected function writeArray(Code\Name $name, string $type, ArrayDefinitionType $origin): string
    {
        $code = 'class ' . $name->getClass() . '(UserList[' . $type . ']):' . "\n";
        $code.= $this->writeCoreSchema('core_schema.list_schema(', ['handler.generate_schema(' . $type . ')']);

        return $code;
    }

    /**
     * @param list<string> $arguments
     */
    private function writeCoreSchema(string $call, array $arguments): string
    {
        $return = '        return ' . $call . implode(', ', $arguments) . ')';
        if (strlen($return) > self::MAX_WIDTH) {
            $return = '        return ' . $call . "\n" . implode('', array_map(fn(string $argument) => '            ' . $argument . ',' . "\n", $arguments)) . '        )';
        }

        $code = '    @classmethod' . "\n";
        $code.= '    def __get_pydantic_core_schema__(' . "\n";
        $code.= '        cls, source_type: Any, handler: GetCoreSchemaHandler' . "\n";
        $code.= '    ) -> CoreSchema:' . "\n";
        $code.= $return . "\n";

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

        // unused imports are removed after the code was generated
        $imports[] = 'from __future__ import annotations';
        $imports[] = 'from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag';
        $imports[] = 'from pydantic_core import CoreSchema, core_schema';
        $imports[] = 'from typing import TYPE_CHECKING, Annotated, Any, Dict, Generic, List, Literal, TypeVar, Union';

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

    /**
     * Removes all imports which are not used by the code and sorts the remaining imports like isort does
     */
    private function optimizeImports(string $code): string
    {
        $imports = [];
        $deferred = [];
        $body = [];
        foreach (explode("\n", $code) as $line) {
            if (preg_match('/^(?:from \S+ )?import .+$/', $line)) {
                $imports[] = $line;
            } elseif (preg_match('/^ +(from \.\S+ import \w+)$/', $line, $matches)) {
                $deferred[] = $matches[1];
            } elseif ($line !== 'if TYPE_CHECKING:') {
                $body[] = $line;
            }
        }

        $body = trim(implode("\n", $body), "\n");

        // comments and string values can contain a name without using it
        $used = (string) preg_replace(['/^\s*#.*$/m', '/(alias|default)="(?:[^"\\\\]|\\\\.)*"/'], '', $body);
        if ($deferred !== []) {
            $used.= ' TYPE_CHECKING';
        }
        $uses = fn(string $name): bool => preg_match('/(?<![\w.])' . preg_quote($name, '/') . '\b/', $used) === 1;

        $sections = ['future' => [], 'standard' => [], 'thirdParty' => [], 'local' => []];
        foreach ($imports as $import) {
            if (!preg_match('/^(?:from (\S+) )?import (.+)$/', $import, $matches)) {
                continue;
            }

            [, $module, $names] = $matches;
            if ($module === '__future__') {
                $sections['future'][$module] = $import;
                continue;
            }

            $names = array_values(array_filter(explode(', ', $names), $uses));
            if ($names === []) {
                continue;
            }

            if ($module === '') {
                // "import x" statements are placed before "from x import y" statements
                $sections['standard'][' ' . $names[0]] = 'import ' . $names[0];
                continue;
            }

            $section = match (true) {
                str_starts_with($module, '.') => 'local',
                in_array($module, ['collections', 'typing'], true) => 'standard',
                default => 'thirdParty',
            };

            $line = 'from ' . $module . ' import ' . implode(', ', $names);
            if (strlen($line) > self::MAX_WIDTH) {
                $line = 'from ' . $module . ' import (' . "\n" . implode('', array_map(fn(string $name) => '    ' . $name . ',' . "\n", $names)) . ')';
            }

            $sections[$section][$module] = $line;
        }

        $blocks = [];
        foreach ($sections as $lines) {
            if ($lines !== []) {
                ksort($lines);
                $blocks[] = implode("\n", $lines);
            }
        }

        if ($deferred !== []) {
            sort($deferred);
            $blocks[] = 'if TYPE_CHECKING:' . "\n" . implode("\n", array_map(fn(string $import) => '    ' . $import, $deferred));
        }

        // two empty lines are only needed before a class, type variables follow after one empty line
        $separator = preg_match('/^\w+ = TypeVar\(/', $body) ? "\n\n" : "\n\n\n";

        return implode("\n\n", $blocks) . $separator . $body . "\n";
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
        $code = 'from typing import Annotated, Literal, Union' . "\n\n";
        $code.= 'from pydantic import BaseModel, Field' . "\n\n";
        $imports = [];
        $classes = [];
        foreach ($chunks->getChunks() as $identifier => $chunk) {
            if (is_string($chunk) && preg_match('/^class (\w+)/m', $chunk, $matches)) {
                $imports[$identifier] = 'from .' . $identifier . ' import ' . $matches[1] . "\n";
                $classes[] = $matches[1];
            }
        }

        ksort($imports);
        $code.= implode('', $imports);

        sort($classes);
        $code.= "\n";
        $code.= '__all__ = [' . "\n" . implode('', array_map(fn(string $class) => '    "' . $class . '",' . "\n", $classes)) . ']' . "\n";

        $code.= "\n";
        $code.= '# resolve all types which could not be imported at the module because of circular imports' . "\n";
        $code.= '_types = {' . "\n";
        $code.= $this->indent . 'name: value for name, value in list(globals().items()) if isinstance(value, type)' . "\n";
        $code.= '}' . "\n";
        // an inherited annotation is resolved at the module of the sub class which does not import those names
        $code.= '_namespace = {' . "\n";
        foreach (['Annotated', 'Field', 'Literal', 'Union'] as $name) {
            $code.= $this->indent . '"' . $name . '": ' . $name . ',' . "\n";
        }
        $code.= $this->indent . '**_types,' . "\n";
        $code.= '}' . "\n";
        $code.= 'for _type in _types.values():' . "\n";
        $code.= $this->indent . 'if _type is not BaseModel and issubclass(_type, BaseModel):' . "\n";
        $code.= $this->indent . $this->indent . '_type.model_rebuild(_types_namespace=_namespace)' . "\n";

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
