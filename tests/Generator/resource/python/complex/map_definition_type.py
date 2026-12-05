from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from .collection_definition_type import CollectionDefinitionType


# Represents a map which contains a dynamic set of key value entries of the same type
class MapDefinitionType(CollectionDefinitionType):
    type: Literal["map"] = Field(alias="type")


