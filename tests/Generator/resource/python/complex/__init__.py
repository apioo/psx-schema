from typing import Annotated, Literal, Union

from pydantic import BaseModel, Field

from .any_property_type import AnyPropertyType
from .array_definition_type import ArrayDefinitionType
from .array_property_type import ArrayPropertyType
from .boolean_property_type import BooleanPropertyType
from .collection_definition_type import CollectionDefinitionType
from .collection_property_type import CollectionPropertyType
from .definition_type import DefinitionType
from .generic_property_type import GenericPropertyType
from .integer_property_type import IntegerPropertyType
from .map_definition_type import MapDefinitionType
from .map_property_type import MapPropertyType
from .number_property_type import NumberPropertyType
from .property_type import PropertyType
from .reference_property_type import ReferencePropertyType
from .scalar_property_type import ScalarPropertyType
from .string_property_type import StringPropertyType
from .struct_definition_type import StructDefinitionType
from .type_schema import TypeSchema

__all__ = [
    "AnyPropertyType",
    "ArrayDefinitionType",
    "ArrayPropertyType",
    "BooleanPropertyType",
    "CollectionDefinitionType",
    "CollectionPropertyType",
    "DefinitionType",
    "GenericPropertyType",
    "IntegerPropertyType",
    "MapDefinitionType",
    "MapPropertyType",
    "NumberPropertyType",
    "PropertyType",
    "ReferencePropertyType",
    "ScalarPropertyType",
    "StringPropertyType",
    "StructDefinitionType",
    "TypeSchema",
]

# resolve all types which could not be imported at the module because of circular imports
_types = {
    name: value for name, value in list(globals().items()) if isinstance(value, type)
}
_namespace = {
    "Annotated": Annotated,
    "Field": Field,
    "Literal": Literal,
    "Union": Union,
    **_types,
}
for _type in _types.values():
    if _type is not BaseModel and issubclass(_type, BaseModel):
        _type.model_rebuild(_types_namespace=_namespace)
