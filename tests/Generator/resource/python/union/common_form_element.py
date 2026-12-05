from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING


class CommonFormElement(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    type: str = Field(alias="type")
    element: Optional[str] = Field(default=None, alias="element")
    name: Optional[str] = Field(default=None, alias="name")
    title: Optional[str] = Field(default=None, alias="title")
    help: Optional[str] = Field(default=None, alias="help")


