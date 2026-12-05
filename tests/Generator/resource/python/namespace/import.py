from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from my.import import StudentMap
from my.import import Student


class Import(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    students: Optional[StudentMap] = Field(default=None, alias="students")
    student: Optional[Student] = Field(default=None, alias="student")


