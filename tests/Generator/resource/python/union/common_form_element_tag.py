from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from .common_form_element import CommonFormElement


class CommonFormElementTag(CommonFormElement):
    type: Literal["http://fusio-project.org/ns/2015/form/tag"] = Field(alias="type")


