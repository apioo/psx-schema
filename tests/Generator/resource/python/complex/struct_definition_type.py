from __future__ import annotations

from typing import TYPE_CHECKING, Annotated, Literal, Union

from pydantic import Field

from .definition_type import DefinitionType

if TYPE_CHECKING:
    from .any_property_type import AnyPropertyType
    from .array_property_type import ArrayPropertyType
    from .boolean_property_type import BooleanPropertyType
    from .generic_property_type import GenericPropertyType
    from .integer_property_type import IntegerPropertyType
    from .map_property_type import MapPropertyType
    from .number_property_type import NumberPropertyType
    from .reference_property_type import ReferencePropertyType
    from .string_property_type import StringPropertyType


# A struct represents a class/structure with a fix set of defined properties
class StructDefinitionType(DefinitionType):
    type: Literal["struct"]
    base: bool | None = None
    discriminator: str | None = None
    mapping: dict[str, str] | None = None
    parent: ReferencePropertyType | None = None
    properties: dict[str, Annotated[Union["AnyPropertyType", "ArrayPropertyType", "BooleanPropertyType", "GenericPropertyType", "IntegerPropertyType", "MapPropertyType", "NumberPropertyType", "ReferencePropertyType", "StringPropertyType"], Field(discriminator="type")]]
