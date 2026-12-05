from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING


P = TypeVar("P")
T = TypeVar("T")
class Map(BaseModel, Generic[P, T]):
    model_config = ConfigDict(populate_by_name=True)
    total_results: Optional[int] = Field(default=None, alias="totalResults")
    parent: Optional[P] = Field(default=None, alias="parent")
    entries: Optional[List[T]] = Field(default=None, alias="entries")


