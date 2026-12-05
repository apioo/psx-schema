from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from .definition_type import DefinitionType

if TYPE_CHECKING:
    from .array_definition_type import ArrayDefinitionType
    from .map_definition_type import MapDefinitionType
    from .struct_definition_type import StructDefinitionType


# TypeSchema specification
class TypeSchema(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    definitions: Dict[str, Annotated[Union["ArrayDefinitionType", "MapDefinitionType", "StructDefinitionType"], Field(discriminator="type")]] = Field(alias="definitions")
    import_: Optional[Dict[str, str]] = Field(default=None, alias="import")
    root: Optional[str] = Field(default=None, alias="root")


