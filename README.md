# Schema

PSX Schema helps you to work with fully typed objects. It provides the following features:

* Transform raw JSON data into fully typed PHP objects and back
* Parse PHP classes into a [TypeSchema](https://typeschema.org/) specification
* Generate DTOs in different languages like TypeScript, Java, C# etc.
* Generate JSON Schema, including flavors for the structured output of AI providers

We also provide a hosted version of this [code generator](https://typeschema.org/generator).
For more integration options you can take a look at the [SDKgen](https://sdkgen.app/) project
which provides a CLI binary and a GitHub action to integrate the code generator.

## Object mapper

The object mapper reads raw JSON data and transforms it into a PHP class. Given the following
`Person` class:

```php
use PSX\Schema\Attribute\Description;

class Person
{
    private ?string $firstName = null;
    private ?string $lastName = null;
    #[Description('Age in years')]
    private ?int $age = null;

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): void
    {
        $this->age = $age;
    }
}
```

you can map JSON data to an object and write it back:

```php
use PSX\Schema\ObjectMapper;
use PSX\Schema\SchemaManager;
use PSX\Schema\SchemaSource;

$json = <<<'JSON'
{
    "firstName": "Ludwig",
    "lastName": "Beethoven",
    "age": 254
}
JSON;

$objectMapper = new ObjectMapper(new SchemaManager());

$person = $objectMapper->readJson($json, SchemaSource::fromClass(Person::class));

assert('Ludwig' === $person->getFirstName());
assert('Beethoven' === $person->getLastName());
assert(254 === $person->getAge());

$json = $objectMapper->writeJson($person);
```

Besides a class there are multiple ways to specify a source, for example a PHP doc type
to read an array of persons:

```php
$json = <<<'JSON'
[
    {
        "firstName": "Ludwig",
        "lastName": "Beethoven",
        "age": 254
    }
]
JSON;

$personList = $objectMapper->readJson($json, SchemaSource::fromType('array<' . Person::class . '>'));

assert(1 === count($personList));
assert('Ludwig' === $personList[0]->getFirstName());

$json = $objectMapper->writeJson($personList);
```

The following sources are available:

| Method                      | Source                                            |
|-----------------------------|---------------------------------------------------|
| `SchemaSource::fromClass`   | A PHP class                                       |
| `SchemaSource::fromType`    | A PHP doc type i.e. `array<string>`               |
| `SchemaSource::fromFile`    | A local TypeSchema file                           |
| `SchemaSource::fromUrl`     | A remote TypeSchema document (`http`/`https`)     |
| `SchemaSource::fromTypeHub` | A document hosted at [TypeHub](https://typehub.cloud/) |

Unknown properties are ignored by default. Pass `false` as second argument to the `ObjectMapper` constructor to
disallow them.

## Code generation

It is possible to transform any DTO class into a [TypeSchema](https://typeschema.org/) specification.
This schema can then be used to generate DTOs in different languages which helps to work with
type-safe objects across different environments.

```php
use PSX\Schema\Generator\Config;
use PSX\Schema\GeneratorFactory;
use PSX\Schema\SchemaManager;
use PSX\Schema\SchemaSource;

$schemaManager = new SchemaManager();
$factory = new GeneratorFactory();

$schema = $schemaManager->getSchema(SchemaSource::fromClass(Person::class));

$generator = $factory->getGenerator(GeneratorFactory::TYPE_JAVA, Config::of('org.typeschema.model'));

$result = $generator->generate($schema);

$result->writeToZip(__DIR__ . '/my_model.zip');
```

Code generators return a `Chunks` object containing one entry per file, which you can write as a
ZIP archive (`writeToZip`) or into a folder (`writeToFolder`). Document formats like JSON Schema
or TypeSchema return a string.

The following formats are supported, each available as `GeneratorFactory::TYPE_*` constant:

| Category  | Formats |
|-----------|---------|
| Languages | `csharp`, `go`, `java`, `kotlin`, `php`, `python`, `ruby`, `rust`, `swift`, `typescript`, `visualbasic` |
| Schema    | `typeschema`, `jsonschema`, `jsonschema-openai`, `jsonschema-anthropic`, `jsonschema-gemini`, `graphql`, `protobuf` |
| Markup    | `html`, `markdown` |

### Console command

The library contains a `PSX\Schema\Console\ParseCommand` which you can register in your
[Symfony Console](https://symfony.com/doc/current/components/console.html) application:

```php
$application->add(new \PSX\Schema\Console\ParseCommand(new SchemaManager()));
```

```bash
php bin/console schema:parse my_schema.json ./output --format=typescript
```

## JSON Schema for AI

Large language models can be constrained to answer with JSON which matches a schema
("structured output"), and tool / function calling uses a schema to describe the parameters.
The providers each support a different subset of [JSON Schema](https://json-schema.org/), so
a schema which works for one may be rejected by another. With this library you define your
model once and generate the matching flavor:

| Type constant                  | Format                 | Generator class                                |
|--------------------------------|------------------------|------------------------------------------------|
| `TYPE_JSONSCHEMA`              | `jsonschema`           | [JsonSchema](src/Generator/JsonSchema.php)     |
| `TYPE_JSONSCHEMA_OPENAI`       | `jsonschema-openai`    | [JsonSchemaOpenAI](src/Generator/JsonSchemaOpenAI.php) |
| `TYPE_JSONSCHEMA_ANTHROPIC`    | `jsonschema-anthropic` | [JsonSchemaAnthropic](src/Generator/JsonSchemaAnthropic.php) |
| `TYPE_JSONSCHEMA_GEMINI`       | `jsonschema-gemini`    | [JsonSchemaGemini](src/Generator/JsonSchemaGemini.php) |

```php
use PSX\Schema\Attribute\Description;
use PSX\Schema\Attribute\Nullable;

class Contact
{
    #[Nullable(false)]
    private ?string $name = null;
    #[Nullable(true)]
    #[Description('Primary email address')]
    private ?string $email = null;

    // getter and setter methods
}

$schema = $schemaManager->getSchema(SchemaSource::fromClass(Contact::class));

$jsonSchema = $factory->getGenerator(GeneratorFactory::TYPE_JSONSCHEMA_OPENAI)->generate($schema);
```

This produces:

```json
{
    "type": "object",
    "properties": {
        "name": {
            "type": "string"
        },
        "email": {
            "description": "Primary email address",
            "type": ["string", "null"]
        }
    },
    "required": ["name", "email"],
    "additionalProperties": false
}
```

You can pass this string to the API of your provider and map the answer of the model back
to a typed object with the [object mapper](#object-mapper).

### Differences between the flavors

| Behavior                                | Default            | OpenAI             | Anthropic          | Gemini               |
|-----------------------------------------|--------------------|--------------------|--------------------|----------------------|
| References                              | `definitions`      | `$defs`            | `$defs`            | `$defs`              |
| Required properties                     | non-nullable       | all                | non-nullable       | non-nullable         |
| `additionalProperties: false`           | no                 | yes                | yes                | no                   |
| Nullable scalar properties              | `nullable` keyword | `type` array       | `type` array       | `anyOf`              |
| Discriminated unions                    | `oneOf`            | `anyOf`            | `anyOf`            | `anyOf`              |
| Parent class properties                 | `allOf`            | merged into child  | merged into child  | merged into child    |
| Discriminator value as `enum`           | no                 | yes                | yes                | yes                  |
| `deprecated`, `default`, `format`       | kept               | removed            | removed            | removed              |
| Any type                                | `{}`               | `string`           | `string`           | `string`             |
| Property names                          | unchanged          | normalized         | normalized         | normalized           |

Things to keep in mind when using the AI flavors:

* "Required" refers to properties marked with `#[Nullable(false)]`. OpenAI requires every
  property, so mark optional values with `#[Nullable(true)]`, otherwise the model must
  always provide a value.
* Normalizing replaces every character other than `A-Z`, `a-z`, `0-9`, `_` and `-` with `_`
  and limits names to 64 characters. A property like `e-mail address` becomes
  `e-mail_address`, so the answer of the model uses the normalized name.
* Maps can not be described with `additionalProperties: false`, so the OpenAI and Anthropic
  flavors throw a `GeneratorException` for them. Either model the data as an array of key value
  objects, or set the `additional_properties_false` option to `false`. The latter keeps the maps
  but the schema is then not usable in the strict mode of those providers.
* If your API does not accept references, set the `inline_definitions` option. Recursive types
  can not be inlined, in this case the generator throws a `GeneratorException`.
* The supported JSON Schema subset of each provider changes over time, please check the
  current documentation of your provider.

### Customization

Every flavor is a preset of options for the `JsonSchema` generator. You can override any of
them with a `Config` object:

```php
use PSX\Schema\Generator\Config;

$config = new Config();
$config->put('remove_format_property', false);

$generator = $factory->getGenerator(GeneratorFactory::TYPE_JSONSCHEMA_OPENAI, $config);
```

| Option                        | Description                                              |
|-------------------------------|----------------------------------------------------------|
| `inline_definitions`          | Inline referenced types instead of using `$ref`          |
| `defs_keyword`                | Use `$defs` instead of `definitions`                     |
| `ref_base`                    | Custom prefix for `$ref` values                          |
| `all_properties_required`     | Mark every property as required                          |
| `additional_properties_false` | Add `additionalProperties: false` to objects             |
| `any_of_discriminated_union`  | Use `anyOf` for discriminated unions                     |
| `resolve_parent_properties`   | Merge parent properties instead of using `allOf`         |
| `any_of_nullable`             | Express nullable scalars with `anyOf`                    |
| `type_nullable`               | Express nullable scalars with a `type` array             |
| `discriminated_value_as_enum` | Add the discriminator value as `enum` to each sub type   |
| `remove_deprecated_property`  | Remove the `deprecated` keyword                          |
| `remove_nullable_property`    | Remove the `nullable` keyword                            |
| `remove_default_property`     | Remove the `default` keyword                             |
| `remove_format_property`      | Remove the `format` keyword                              |
| `any_value_as_string`         | Describe any values as `string`                          |
| `normalize_property_names`    | Normalize property names                                 |

## TypeSchema specification

It is possible to transform an existing [TypeSchema](https://typeschema.org/) specification into a PHP DTO class.
For example let's take a look at the following specification, which describes a person:

```json
{
  "definitions": {
    "Person": {
      "type": "struct",
      "properties": {
        "firstName": {
          "type": "string"
        },
        "age": {
          "description": "Age in years",
          "type": "integer"
        }
      }
    }
  },
  "root": "Person"
}
```

It is then possible to turn this specification into a ready-to-use PHP class:

```php
$schema = $schemaManager->getSchema(SchemaSource::fromFile(__DIR__ . '/my_schema.json'));

$generator = $factory->getGenerator(GeneratorFactory::TYPE_PHP, Config::of('App\\Model'));

$result = $generator->generate($schema);

$files = $result->writeToFolder(__DIR__, $generator->getFileName(...), $generator->getFileContent(...));

// writeToFolder returns a PHP generator, iterate it to write the files
foreach ($files as $file) {
    echo 'Wrote: ' . $file . "\n";
}
```

This results in the following PHP class:

```php
<?php

declare(strict_types = 1);

namespace App\Model;

use PSX\Schema\Attribute\Description;

class Person implements \JsonSerializable, \PSX\Record\RecordableInterface
{
    protected ?string $firstName = null;
    #[Description('Age in years')]
    protected ?int $age = null;
    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }
    public function setAge(?int $age): void
    {
        $this->age = $age;
    }
    public function getAge(): ?int
    {
        return $this->age;
    }
    /**
     * @return \PSX\Record\RecordInterface<mixed>
     */
    public function toRecord(): \PSX\Record\RecordInterface
    {
        /** @var \PSX\Record\Record<mixed> $record */
        $record = new \PSX\Record\Record();
        $record->put('firstName', $this->firstName);
        $record->put('age', $this->age);
        return $record;
    }
    public function jsonSerialize(): object
    {
        return (object) $this->toRecord()->getAll();
    }
}
```

Every generated PHP class also implements the `JsonSerializable` interface, so you can simply encode an object to JSON.

```php
$person = new \App\Model\Person();
$person->setFirstName('foo');
$person->setAge(32);

echo json_encode($person);
// {"firstName":"foo","age":32}
```

## Attributes

The following attributes of the `PSX\Schema\Attribute` namespace are available:

| Attribute     | Target         | Example                                 |
|---------------|----------------|-----------------------------------------|
| Deprecated    | Class/Property | `#[Deprecated(true)]`                   |
| DerivedType   | Class          | `#[DerivedType(Person::class, 'person')]` |
| Description   | Class/Property | `#[Description('content')]`             |
| Discriminator | Class          | `#[Discriminator('type')]`              |
| Exclude       | Property       | `#[Exclude]`                            |
| Format        | Property       | `#[Format('date-time')]`                |
| Key           | Property       | `#[Key('my-complex-name')]`             |
| Nullable      | Property       | `#[Nullable(true)]`                     |
