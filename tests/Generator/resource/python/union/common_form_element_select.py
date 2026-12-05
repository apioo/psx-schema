from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from .common_form_element import CommonFormElement
from .common_form_element_select_option import CommonFormElementSelectOption


class CommonFormElementSelect(CommonFormElement):
    type: Literal["http://fusio-project.org/ns/2015/form/select"] = Field(alias="type")
    options: Optional[List[CommonFormElementSelectOption]] = Field(default=None, alias="options")


