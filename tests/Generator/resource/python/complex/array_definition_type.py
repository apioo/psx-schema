from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from .collection_definition_type import CollectionDefinitionType


# Represents an array which contains a dynamic list of values of the same type
class ArrayDefinitionType(CollectionDefinitionType):
    type: Literal["array"] = Field(alias="type")


