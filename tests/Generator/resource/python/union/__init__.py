from typing import Annotated, Literal, Union

from pydantic import BaseModel, Field

from .common_form_container import CommonFormContainer
from .common_form_element import CommonFormElement
from .common_form_element_input import CommonFormElementInput
from .common_form_element_select import CommonFormElementSelect
from .common_form_element_select_option import CommonFormElementSelectOption
from .common_form_element_tag import CommonFormElementTag
from .common_form_element_text_area import CommonFormElementTextArea

__all__ = [
    "CommonFormContainer",
    "CommonFormElement",
    "CommonFormElementInput",
    "CommonFormElementSelect",
    "CommonFormElementSelectOption",
    "CommonFormElementTag",
    "CommonFormElementTextArea",
]

# resolve all types which could not be imported at the module because of circular imports
_types = {
    name: value for name, value in list(globals().items()) if isinstance(value, type)
}
_namespace = {
    "Annotated": Annotated,
    "Field": Field,
    "Literal": Literal,
    "Union": Union,
    **_types,
}
for _type in _types.values():
    if _type is not BaseModel and issubclass(_type, BaseModel):
        _type.model_rebuild(_types_namespace=_namespace)
