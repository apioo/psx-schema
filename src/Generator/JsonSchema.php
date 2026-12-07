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

use JsonException;
use PSX\Json\Parser;
use PSX\Schema\DefinitionsInterface;
use PSX\Schema\Exception\GeneratorException;
use PSX\Schema\Exception\TypeNotFoundException;
use PSX\Schema\GeneratorInterface;
use PSX\Schema\SchemaInterface;
use PSX\Schema\Type\AnyPropertyType;
use PSX\Schema\Type\ArrayTypeInterface;
use PSX\Schema\Type\Factory\PropertyTypeFactory;
use PSX\Schema\Type\GenericPropertyType;
use PSX\Schema\Type\MapTypeInterface;
use PSX\Schema\Type\PropertyTypeAbstract;
use PSX\Schema\Type\ReferencePropertyType;
use PSX\Schema\Type\ScalarPropertyType;
use PSX\Schema\Type\StructDefinitionType;
use PSX\Schema\TypeInterface;
use PSX\Schema\TypeUtil;

/**
 * JsonSchema
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class JsonSchema implements GeneratorInterface
{
    private const ATTRIBUTE_DISCRIMINATOR_TYPE = 'discriminator_type';
    private const ATTRIBUTE_DISCRIMINATOR_VALUE = 'discriminator_value';

    private string $definitionKey;
    private string $refBase;
    private bool $inlineDefinitions;
    private bool $defsKeyword;
    private bool $allPropertiesRequired;
    private bool $additionalPropertiesFalse;
    private bool $anyOfDiscriminatedUnion;
    private bool $resolveParentProperties;
    private bool $anyOfNullable;
    private bool $typeNullable;
    private bool $nullableByDefault;
    private bool $discriminatedValueAsEnum;
    private bool $removeDeprecatedProperty;
    private bool $removeNullableProperty;
    private bool $removeDefaultProperty;
    private bool $removeFormatProperty;
    private bool $anyValueAsString;
    private bool $normalizePropertyNames;

    private array $inlineStack = [];
    private array $genericStack = [];

    public function __construct(?Config $config = null)
    {
        $openAIMode = (bool) ($config?->get('openai_mode') ?? false);
        if ($openAIMode === true) {
            $config = JsonSchemaOpenAI::getConfig($config);
        }

        $this->inlineDefinitions = (bool) ($config?->get('inline_definitions') ?? false);
        $this->defsKeyword = (bool) ($config?->get('defs_keyword') ?? false);
        $this->allPropertiesRequired = (bool) ($config?->get('all_properties_required') ?? false);
        $this->additionalPropertiesFalse = (bool) ($config?->get('additional_properties_false') ?? false);
        $this->anyOfDiscriminatedUnion = (bool) ($config?->get('any_of_discriminated_union') ?? false);
        $this->resolveParentProperties = (bool) ($config?->get('resolve_parent_properties') ?? false);
        $this->anyOfNullable = (bool) ($config?->get('any_of_nullable') ?? false);
        $this->typeNullable = (bool) ($config?->get('type_nullable') ?? false);
        $this->nullableByDefault = (bool) ($config?->get('nullable_by_default') ?? false);
        $this->discriminatedValueAsEnum = (bool) ($config?->get('discriminated_value_as_enum') ?? false);
        $this->removeDeprecatedProperty = (bool) ($config?->get('remove_deprecated_property') ?? false);
        $this->removeNullableProperty = (bool) ($config?->get('remove_nullable_property') ?? false);
        $this->removeDefaultProperty = (bool) ($config?->get('remove_default_property') ?? false);
        $this->removeFormatProperty = (bool) ($config?->get('remove_format_property') ?? false);
        $this->anyValueAsString = (bool) ($config?->get('any_value_as_string') ?? false);
        $this->normalizePropertyNames = (bool) ($config?->get('normalize_property_names') ?? false);

        $this->definitionKey = $this->defsKeyword ? '$defs' : 'definitions';
        $this->refBase = $config?->get('ref_base') ?? '#/' . $this->definitionKey . '/';
    }

    public function generate(SchemaInterface $schema): Code\Chunks|string
    {
        try {
            $data = $this->toArray($schema->getDefinitions(), $schema->getRoot());

            return Parser::encode($data);
        } catch (TypeNotFoundException|JsonException $e) {
            throw new GeneratorException($e->getMessage(), previous: $e);
        }
    }

    /**
     * @throws GeneratorException
     * @throws TypeNotFoundException
     */
    public function toArray(DefinitionsInterface $definitions, ?string $root): array
    {
        $result = [];
        $this->inlineStack = [];

        // must happen before we generate any type, since also the root type can be a discriminated union
        if ($this->discriminatedValueAsEnum) {
            foreach ($definitions->getAllTypes() as $type) {
                if ($type instanceof StructDefinitionType) {
                    $this->setDiscriminatorType($type, $definitions);
                }
            }
        }

        if ($root !== null && $definitions->hasType($root)) {
            $this->inlineStack[$root] = true;
            $object = $this->generateType($definitions->getType($root), $definitions);
            unset($this->inlineStack[$root]);
        } else {
            $object = [];
            $root = null;
        }

        if ($this->inlineDefinitions === false && !$definitions->isEmpty()) {
            $types = $this->generateDefinitions($definitions);

            if ($root !== null) {
                // the root type is only needed at the definitions in case it is referenced
                [$ns, $name] = TypeUtil::split($root);
                $others = array_diff_key($types, [$name => true]);
                if (!$this->containsReference([$object, $others], $this->refBase . $name)) {
                    unset($types[$name]);
                }
            }

            if (!empty($types)) {
                $result[$this->definitionKey] = $types;
            }
        }

        return array_merge($result, $object);
    }

    /**
     * @throws GeneratorException
     * @throws TypeNotFoundException
     */
    public function toProperty(PropertyTypeAbstract $type, DefinitionsInterface $definitions): mixed
    {
        return $this->generateType($type, $definitions);
    }

    /**
     * @throws GeneratorException
     * @throws TypeNotFoundException
     */
    protected function generateDefinitions(DefinitionsInterface $definitions): array
    {
        $result = [];
        $types  = $definitions->getAllTypes();

        ksort($types);

        foreach ($types as $ref => $type) {
            [$ns, $name] = TypeUtil::split($ref);

            // we skip generic types, those are resolved inline
            if (TypeUtil::contains($type, GenericPropertyType::class)) {
                continue;
            }

            $result[$name] = $this->generateType($type, $definitions);
        }

        return $result;
    }

    /**
     * @throws GeneratorException
     * @throws TypeNotFoundException
     */
    protected function generateType(TypeInterface $type, DefinitionsInterface $definitions, ?array $template = null)
    {
        TypeUtil::normalize($type);

        $data = $type->toArray();

        if ($this->removeDeprecatedProperty && isset($data['deprecated'])) {
            unset($data['deprecated']);
        }

        if ($this->removeNullableProperty && isset($data['nullable'])) {
            unset($data['nullable']);
        }

        if ($this->removeDefaultProperty && isset($data['default'])) {
            unset($data['default']);
        }

        if ($this->removeFormatProperty && isset($data['format'])) {
            unset($data['format']);
        }

        if ($type instanceof StructDefinitionType) {
            $data['type'] = 'object';

            if (isset($data['base'])) {
                unset($data['base']);
            }

            $discriminator = null;
            if (isset($data['discriminator'])) {
                $discriminator = $data['discriminator'];
                unset($data['discriminator']);
            }

            $mapping = null;
            if (isset($data['mapping'])) {
                $mapping = $data['mapping'];
                unset($data['mapping']);
            }

            if (!empty($discriminator) && !empty($mapping)) {
                if ($this->inlineDefinitions) {
                    // there are no definitions which we could reference, so we need to inline all sub types
                    return $this->resolveInlineDiscriminatedUnion($type, $definitions, $template);
                } elseif ($this->anyOfDiscriminatedUnion) {
                    return $this->resolveAnyOfDiscriminatedUnion($mapping);
                } else {
                    return $this->resolveDiscriminatedUnion($discriminator, $mapping);
                }
            }

            $parent = $type->getParent();
            if ($parent instanceof ReferencePropertyType) {
                $template = $parent->getTemplate();

                unset($data['parent']);
            }

            $parentProperties = [];
            $parentRequired = [];
            if ($this->resolveParentProperties && $parent instanceof ReferencePropertyType) {
                $resolvedParent = $definitions->getType($parent->getTarget());
                if ($resolvedParent instanceof StructDefinitionType && !empty($resolvedParent->getDiscriminator())) {
                    // we need the properties of the base type and not the discriminated union of all sub types
                    $resolvedParent = clone $resolvedParent;
                    $resolvedParent->setDiscriminator(null);
                }

                $parentType = $this->generateType($resolvedParent, $definitions, $template);

                if (isset($parentType['properties'])) {
                    $parentProperties = $parentType['properties'];
                }

                if (isset($parentType['required'])) {
                    $parentRequired = $parentType['required'];
                }
            }

            $sourceDiscriminatorType = !$this->discriminatedValueAsEnum ? null : $type->getAttribute(self::ATTRIBUTE_DISCRIMINATOR_TYPE);
            $sourceDiscriminatorValue = !$this->discriminatedValueAsEnum ? null : $type->getAttribute(self::ATTRIBUTE_DISCRIMINATOR_VALUE);

            // the discriminator property can also be inherited from the parent
            if (!empty($sourceDiscriminatorType) && !empty($sourceDiscriminatorValue) && isset($parentProperties[$sourceDiscriminatorType]['type'])) {
                $parentProperties[$sourceDiscriminatorType]['type'] = 'string';
                $parentProperties[$sourceDiscriminatorType]['enum'] = [$sourceDiscriminatorValue];
                unset($parentProperties[$sourceDiscriminatorType]['default']);
            }

            $properties = [];
            $required = [];
            $originalNames = $this->normalizePropertyNames ? $this->getParentPropertyNames($type, $definitions) : [];
            if (isset($data['properties'])) {
                foreach ($data['properties'] as $key => $property) {
                    if ($this->normalizePropertyNames) {
                        $originalName = (string) $key;
                        $key = self::normalizePropertyName($originalName);

                        if (isset($originalNames[$key]) && $originalNames[$key] !== $originalName) {
                            throw new GeneratorException('Property names "' . $originalNames[$key] . '" and "' . $originalName . '" are both normalized to "' . $key . '"');
                        }

                        $originalNames[$key] = $originalName;
                    }

                    $properties[$key] = $this->generateType($property, $definitions, $template);

                    if ($property instanceof ScalarPropertyType && !empty($sourceDiscriminatorType) && $sourceDiscriminatorType === $key && !empty($sourceDiscriminatorValue)) {
                        $properties[$key]['enum'] = [$sourceDiscriminatorValue];

                        if (isset($properties[$key]['default'])) {
                            unset($properties[$key]['default']);
                        }
                    } elseif ($property instanceof PropertyTypeAbstract && $this->isNullableProperty($property)) {
                        $properties[$key] = $this->makeNullable($properties[$key]);
                    }

                    if ($property instanceof PropertyTypeAbstract && ($property->isNullable() === false || $this->allPropertiesRequired)) {
                        $required[] = $key;
                    }
                }
            }

            $allProperties = array_merge($parentProperties, $properties);
            if (count($allProperties) > 0) {
                $data['properties'] = $allProperties;
            }

            $allRequired = array_values(array_unique(array_merge($parentRequired, $required)));
            if (count($allRequired) > 0) {
                $data['required'] = $allRequired;
            }

            if ($this->additionalPropertiesFalse) {
                $data['additionalProperties'] = false;
            }

            if (!$this->resolveParentProperties && $parent instanceof ReferencePropertyType) {
                if (!isset($data['properties'])) {
                    // in case $data is of type object and has no other properties we can simply return the type
                    return $this->generateType($parent, $definitions, $template);
                } else {
                    return [
                        'allOf' => [
                            $this->generateType($parent, $definitions, $template),
                            $data,
                        ]
                    ];
                }
            } else {
                return $data;
            }
        } elseif ($type instanceof MapTypeInterface) {
            if ($this->additionalPropertiesFalse) {
                throw new GeneratorException('Maps can not be described in case "additional_properties_false" is enabled, either disable this option, note that the schema is then not usable in a strict mode, or use an array of key value objects instead');
            }

            $data['type'] = 'object';

            if (isset($data['schema']) && $data['schema'] instanceof TypeInterface) {
                $data['additionalProperties'] = $this->generateValueType($data['schema'], $definitions, $template);
                unset($data['schema']);
            }

            return $data;
        } elseif ($type instanceof ArrayTypeInterface) {
            $data['type'] = 'array';

            if (isset($data['schema']) && $data['schema'] instanceof TypeInterface) {
                $data['items'] = $this->generateValueType($data['schema'], $definitions, $template);
                unset($data['schema']);
            }

            return $data;
        } elseif ($type instanceof ReferencePropertyType) {
            $target = $type->getTarget();
            if (empty($target)) {
                return (object) [];
            }

            $targetType = $definitions->getType($target);
            $hasGenerics = TypeUtil::contains($targetType, GenericPropertyType::class);

            if ($hasGenerics) {
                // in case the referenced type has generics we resolve
                // generic types are always inlined so we can not resolve recursive types
                $key = $target . json_encode($type->getTemplate());
                if (isset($this->genericStack[$key])) {
                    throw new GeneratorException('Could not resolve recursive generic type ' . $target);
                }

                $this->genericStack[$key] = true;

                try {
                    return $this->generateType($targetType, $definitions, $type->getTemplate());
                } finally {
                    unset($this->genericStack[$key]);
                }
            } else {
                if ($this->inlineDefinitions === false) {
                    [$ns, $name] = TypeUtil::split($target);

                    return [
                        '$ref' => $this->refBase . $name
                    ];
                } else {
                    return $this->generateInline($target, $definitions);
                }
            }
        } elseif ($type instanceof AnyPropertyType) {
            if ($this->anyValueAsString) {
                $data['type'] = 'string';

                return (object) $data;
            } else {
                return (object) [];
            }
        } elseif ($type instanceof GenericPropertyType) {
            $target = $template[$type->getName()] ?? throw new GeneratorException('Could not resolve generic type ' . $type->getName());

            return $this->generateType(PropertyTypeFactory::getReference($target), $definitions, $template);
        } else {
            return $data;
        }
    }

    private function resolveDiscriminatedUnion(string $discriminator, array $mapping): array
    {
        $items = [];
        $mappingValues = [];
        foreach ($mapping as $mappingTypeName => $mappingValue) {
            $ref = $this->refBase . $mappingTypeName;

            $items[] = [
                '$ref' => $ref,
            ];

            $mappingValues[$mappingValue] = $ref;
        }

        return [
            'oneOf' => $items,
            'discriminator' => $discriminator,
            'mapping' => $mappingValues,
        ];
    }

    private function resolveAnyOfDiscriminatedUnion(array $mapping): array
    {
        $items = [];
        foreach ($mapping as $mappingTypeName => $mappingValue) {
            $ref = $this->refBase . $mappingTypeName;

            $items[] = [
                '$ref' => $ref,
            ];
        }

        return [
            'anyOf' => $items,
        ];
    }

    /**
     * @throws GeneratorException
     * @throws TypeNotFoundException
     */
    private function resolveInlineDiscriminatedUnion(StructDefinitionType $type, DefinitionsInterface $definitions, ?array $template): array
    {
        if ($this->discriminatedValueAsEnum) {
            $this->setDiscriminatorType($type, $definitions);
        }

        $items = [];
        foreach (array_keys($type->getMapping() ?? []) as $mappingTypeName) {
            $items[] = $this->generateInline($mappingTypeName, $definitions, $template);
        }

        return [
            $this->anyOfDiscriminatedUnion ? 'anyOf' : 'oneOf' => $items,
        ];
    }

    /**
     * Inlines the provided type, a recursive type can not be inlined since this would result in an endless schema
     *
     * @throws GeneratorException
     * @throws TypeNotFoundException
     */
    private function generateInline(string $target, DefinitionsInterface $definitions, ?array $template = null): mixed
    {
        if (isset($this->inlineStack[$target])) {
            throw new GeneratorException('Could not inline recursive type ' . $target);
        }

        $type = $definitions->getType($target);
        $resolveParentProperties = $this->resolveParentProperties;

        // a sub type of a discriminated union must not reference its parent since the parent contains all sub types
        $parent = $type instanceof StructDefinitionType ? $type->getParent() : null;
        if ($parent instanceof ReferencePropertyType) {
            $parentType = $definitions->getType($parent->getTarget());
            if ($parentType instanceof StructDefinitionType && !empty($parentType->getDiscriminator())) {
                $this->resolveParentProperties = true;
            }
        }

        $this->inlineStack[$target] = true;

        try {
            return $this->generateType($type, $definitions, $template);
        } finally {
            unset($this->inlineStack[$target]);
            $this->resolveParentProperties = $resolveParentProperties;
        }
    }

    /**
     * Generates the schema of a map value or array item, in contrast to a struct property it can not be omitted so in
     * case it is nullable we need to describe this explicitly
     *
     * @param array<string, string>|null $template
     * @throws GeneratorException
     * @throws TypeNotFoundException
     */
    private function generateValueType(TypeInterface $type, DefinitionsInterface $definitions, ?array $template): mixed
    {
        $schema = $this->generateType($type, $definitions, $template);

        if ($type instanceof PropertyTypeAbstract && $type->isNullable() === true) {
            return $this->makeNullable($schema);
        }

        return $schema;
    }

    /**
     * In TypeSchema a property without an explicit nullable value can be omitted or null, JSON Schema distinguishes
     * between an optional and a nullable property. By default we describe such a property only as optional, through
     * the "nullable_by_default" option it accepts also null, this is required i.e. in case all properties are required
     * or to describe data where unset properties are serialized as null
     */
    private function isNullableProperty(PropertyTypeAbstract $property): bool
    {
        $nullable = $property->isNullable();
        if ($nullable === null) {
            return $this->nullableByDefault;
        }

        return $nullable;
    }

    private function makeNullable(mixed $schema): mixed
    {
        if (!$this->anyOfNullable && !$this->typeNullable) {
            return $schema;
        }

        $original = $schema;
        $schema = (array) $schema;
        if (count($schema) === 0) {
            // an empty schema i.e. for an any type accepts already every value including null
            return $original;
        }

        if ($this->typeNullable && is_string($schema['type'] ?? null)) {
            $schema['type'] = [$schema['type'], 'null'];

            return $schema;
        }

        // in case we have no type keyword i.e. a reference we need to use anyOf
        $result = [];
        if (isset($schema['description'])) {
            $result['description'] = $schema['description'];
            unset($schema['description']);
        }

        $result['anyOf'] = [
            $schema,
            ['type' => 'null']
        ];

        return $result;
    }

    /**
     * Returns the original property names of all parent types indexed by the normalized name
     *
     * @throws TypeNotFoundException
     */
    private function getParentPropertyNames(StructDefinitionType $type, DefinitionsInterface $definitions): array
    {
        $result = [];
        $visited = [];
        $parent = $type->getParent();

        while ($parent instanceof ReferencePropertyType && !isset($visited[$parent->getTarget()])) {
            $visited[$parent->getTarget()] = true;

            $parentType = $definitions->getType($parent->getTarget());
            if (!$parentType instanceof StructDefinitionType) {
                break;
            }

            foreach (array_keys($parentType->getProperties() ?? []) as $name) {
                $result[self::normalizePropertyName((string) $name)] = (string) $name;
            }

            $parent = $parentType->getParent();
        }

        return $result;
    }

    private function containsReference(mixed $data, string $ref): bool
    {
        if (is_array($data) || $data instanceof \stdClass) {
            foreach ((array) $data as $value) {
                if ($this->containsReference($value, $ref)) {
                    return true;
                }
            }

            return false;
        }

        return $data === $ref;
    }

    private function setDiscriminatorType(StructDefinitionType $type, DefinitionsInterface $definitions): void
    {
        $discriminator = $type->getDiscriminator();
        $mapping = $type->getMapping();

        if (empty($discriminator) || empty($mapping)) {
            return;
        }

        foreach ($mapping as $mappingTypeName => $mappingValue) {
            $type = $definitions->getType($mappingTypeName);
            if (!$type instanceof StructDefinitionType) {
                continue;
            }

            $type->setAttribute(self::ATTRIBUTE_DISCRIMINATOR_TYPE, $discriminator);
            $type->setAttribute(self::ATTRIBUTE_DISCRIMINATOR_VALUE, $mappingValue);
        }
    }

    public static function normalizePropertyName(string $propertyName): string
    {
        $propertyName = preg_replace('/[^A-Za-z0-9_-]/', '_', $propertyName);
        $propertyName = preg_replace('/_+/', '_', $propertyName);

        if (strlen($propertyName) > 64) {
            $propertyName = substr($propertyName, 0, 64);
        }

        return rtrim($propertyName, '_');
    }
}
