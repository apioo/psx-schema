from __future__ import annotations
from pydantic import BaseModel, ConfigDict, Field, GetCoreSchemaHandler, Tag
from pydantic_core import CoreSchema, core_schema
from typing import Any, Dict, Generic, List, Optional, TypeVar, Annotated, Union, Literal, TYPE_CHECKING
from .common_form_element import CommonFormElement

if TYPE_CHECKING:
    from .common_form_element_input import CommonFormElementInput
    from .common_form_element_select import CommonFormElementSelect
    from .common_form_element_tag import CommonFormElementTag
    from .common_form_element_text_area import CommonFormElementTextArea


class CommonFormContainer(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    element: List[Annotated[Union["CommonFormElementInput", "CommonFormElementSelect", "CommonFormElementTag", "CommonFormElementTextArea"], Field(discriminator="type")]] = Field(alias="element")


