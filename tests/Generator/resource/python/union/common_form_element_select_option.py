from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING


class CommonFormElementSelectOption(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    key: Optional[str] = Field(default=None, alias="key")
    value: Optional[str] = Field(default=None, alias="value")


