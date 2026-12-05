from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from .human_type import HumanType


class Student(HumanType):
    matricle_number: Optional[str] = Field(default=None, alias="matricleNumber")


