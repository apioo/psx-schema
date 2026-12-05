from pydantic import BaseModel
from .property_type import PropertyType
from .any_property_type import AnyPropertyType
from .definition_type import DefinitionType
from .collection_definition_type import CollectionDefinitionType
from .array_definition_type import ArrayDefinitionType
from .collection_property_type import CollectionPropertyType
from .array_property_type import ArrayPropertyType
from .scalar_property_type import ScalarPropertyType
from .boolean_property_type import BooleanPropertyType
from .generic_property_type import GenericPropertyType
from .integer_property_type import IntegerPropertyType
from .map_definition_type import MapDefinitionType
from .map_property_type import MapPropertyType
from .number_property_type import NumberPropertyType
from .reference_property_type import ReferencePropertyType
from .string_property_type import StringPropertyType
from .struct_definition_type import StructDefinitionType
from .type_schema import TypeSchema

# resolve all types which could not be imported at the module because of circular imports
_types = {name: value for name, value in list(globals().items()) if isinstance(value, type)}
for _type in _types.values():
    if _type is not BaseModel and issubclass(_type, BaseModel):
        _type.model_rebuild(_types_namespace=_types)
