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

namespace PSX\Schema\Visitor;

use ArrayAccess;
use ArrayIterator;
use PSX\DateTime\LocalDate;
use PSX\DateTime\LocalDateTime;
use PSX\DateTime\LocalTime;
use PSX\DateTime\OffsetDateTime;
use PSX\Record\Record;
use PSX\Schema\Exception\TraverserException;
use PSX\Schema\Type\ArrayDefinitionType;
use PSX\Schema\Type\ArrayTypeInterface;
use PSX\Schema\Type\BooleanPropertyType;
use PSX\Schema\Type\DefinitionTypeAbstract;
use PSX\Schema\Type\IntegerPropertyType;
use PSX\Schema\Type\MapDefinitionType;
use PSX\Schema\Type\MapTypeInterface;
use PSX\Schema\Type\NumberPropertyType;
use PSX\Schema\Type\StringPropertyType;
use PSX\Schema\Type\StructDefinitionType;
use PSX\Schema\Validation\ValidatorInterface;
use PSX\Schema\VisitorInterface;
use ReflectionClass;
use ReflectionException;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionUnionType;
use stdClass;

/**
 * TypeVisitor
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class TypeVisitor implements VisitorInterface
{
    private ?ValidatorInterface $validator;

    public function __construct(?ValidatorInterface $validator = null)
    {
        $this->validator = $validator;
    }

    public function visitStruct(stdClass $data, StructDefinitionType $type, string $path): object
    {
        $discriminator = $type->getDiscriminator();
        $mapping = $type->getMapping();

        if (!empty($discriminator)) {
            $type = $data->{$discriminator} ?? throw new TraverserException('Configured discriminator property is not available');
            $className = $mapping[$type] ?? throw new TraverserException('Provided discriminator type is not available');
        } else {
            $className = $type->getAttribute(DefinitionTypeAbstract::ATTR_CLASS);
        }

        if (!empty($className) && class_exists($className)) {
            $mapping = $type->getAttribute(DefinitionTypeAbstract::ATTR_MAPPING) ?: [];
            $vars = get_object_vars($data);

            $class = new ReflectionClass($className);
            $record = $class->newInstanceArgs($this->getConstructorArguments($class, $vars, $mapping));

            foreach ($vars as $key => $value) {
                try {
                    $name = $mapping[$key] ?? $key;

                    $method = $class->getMethod('set' . ucfirst($name));
                    $method->invokeArgs($record, [$this->adaptValue($value, $method->getParameters()[0] ?? null)]);
                } catch (ReflectionException) {
                    // method does not exist
                }
            }
        } else {
            $record = Record::fromObject($data);
        }

        if ($this->validator !== null) {
            $this->validator->validate($path, $record);
        }

        return $record;
    }

    public function visitMap(stdClass $data, MapTypeInterface $type, string $path): object
    {
        $className = $type instanceof MapDefinitionType ? $type->getAttribute(DefinitionTypeAbstract::ATTR_CLASS) : null;
        if (!empty($className)) {
            $class = new ReflectionClass($className);
            $record = $class->newInstance();

            if (!$record instanceof ArrayAccess) {
                throw new TraverserException('Map implementation must implement the ArrayAccess interface');
            }

            foreach (get_object_vars($data) as $key => $value) {
                $record->offsetSet($key, $value);
            }
        } else {
            $record = Record::fromObject($data);
        }

        if ($this->validator !== null) {
            $this->validator->validate($path, $record);
        }

        return $record;
    }

    public function visitArray(array $data, ArrayTypeInterface $type, string $path): mixed
    {
        $className = $type instanceof ArrayDefinitionType ? $type->getAttribute(DefinitionTypeAbstract::ATTR_CLASS) : null;
        if (!empty($className)) {
            $class = new ReflectionClass($className);
            $record = $class->newInstance();

            if (!$record instanceof ArrayIterator) {
                throw new TraverserException('Array implementation must extend the ArrayIterator class');
            }

            foreach ($data as $value) {
                $record->append($value);
            }
        } else {
            $record = $data;
        }

        if ($this->validator !== null) {
            $this->validator->validate($path, $record);
        }

        return $record;
    }

    public function visitBoolean(bool $data, BooleanPropertyType $type, string $path): bool
    {
        if ($this->validator !== null) {
            $this->validator->validate($path, $data);
        }

        return $data;
    }

    public function visitNumber(float|int $data, NumberPropertyType $type, string $path): float|int
    {
        if ($this->validator !== null) {
            $this->validator->validate($path, $data);
        }

        return $data;
    }

    public function visitInteger(int $data, IntegerPropertyType $type, string $path): int
    {
        if ($this->validator !== null) {
            $this->validator->validate($path, $data);
        }

        return $data;
    }

    public function visitString(string $data, StringPropertyType $type, string $path): string
    {
        if ($this->validator !== null) {
            $this->validator->validate($path, $data);
        }

        return $data;
    }

    public function visitDate(string $data, StringPropertyType $type, string $path): LocalDate
    {
        $result = LocalDate::parse($data);

        if ($this->validator !== null) {
            $this->validator->validate($path, $result);
        }

        return $result;
    }

    public function visitDateTime(string $data, StringPropertyType $type, string $path): OffsetDateTime
    {
        $result = OffsetDateTime::parse($data);

        if ($this->validator !== null) {
            $this->validator->validate($path, $result);
        }

        return $result;
    }

    public function visitTime(string $data, StringPropertyType $type, string $path): LocalTime
    {
        $result = LocalTime::parse($data);

        if ($this->validator !== null) {
            $this->validator->validate($path, $result);
        }

        return $result;
    }

    /**
     * Models which still use a LocalDateTime for a date-time value receive a LocalDateTime
     */
    private function adaptValue(mixed $value, ?ReflectionParameter $parameter): mixed
    {
        if (!$value instanceof OffsetDateTime) {
            return $value;
        }

        $type = $parameter?->getType();
        $types = $type instanceof ReflectionUnionType ? $type->getTypes() : [$type];
        $names = array_map(fn($type) => $type instanceof ReflectionNamedType ? $type->getName() : null, $types);

        if (in_array(LocalDateTime::class, $names, true) && !in_array(OffsetDateTime::class, $names, true)) {
            return LocalDateTime::from($value->toDateTime());
        }

        return $value;
    }

    /**
     * @param ReflectionClass<object> $class
     * @param array<string, mixed> $vars
     * @param array<string, string> $mapping
     * @return array<string, mixed>
     * @throws TraverserException
     */
    private function getConstructorArguments(ReflectionClass $class, array $vars, array $mapping): array
    {
        $constructor = $class->getConstructor();
        if (!$constructor instanceof ReflectionMethod) {
            return [];
        }

        $parameters = [];
        foreach ($constructor->getParameters() as $parameter) {
            $parameters[$parameter->getName()] = $parameter;
        }

        if (count($parameters) === 0) {
            return [];
        }

        $arguments = [];
        foreach ($vars as $key => $value) {
            $name = $mapping[$key] ?? $key;

            $parameter = $parameters[$name] ?? null;
            if ($parameter instanceof ReflectionParameter) {
                $arguments[$parameter->getName()] = $this->adaptValue($value, $parameter);
            }
        }

        foreach ($parameters as $parameter) {
            if (isset($arguments[$parameter->getName()])) {
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                continue;
            }

            if ($parameter->allowsNull()) {
                $arguments[$parameter->getName()] = null;
                continue;
            }

            throw new TraverserException('Required property "' . $parameter->getName() . '" not provided');
        }

        return $arguments;
    }
}
