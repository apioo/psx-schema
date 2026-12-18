from __future__ import annotations

from typing import TYPE_CHECKING, Annotated, Union

from pydantic import BaseModel, ConfigDict, Field

if TYPE_CHECKING:
    from .common_form_element_input import CommonFormElementInput
    from .common_form_element_select import CommonFormElementSelect
    from .common_form_element_tag import CommonFormElementTag
    from .common_form_element_text_area import CommonFormElementTextArea


class CommonFormContainer(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    element: list[Annotated[Union["CommonFormElementInput", "CommonFormElementSelect", "CommonFormElementTag", "CommonFormElementTextArea"], Field(discriminator="type")]]
