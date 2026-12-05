from pydantic import BaseModel
from .common_form_container import CommonFormContainer
from .common_form_element import CommonFormElement
from .common_form_element_input import CommonFormElementInput
from .common_form_element_select import CommonFormElementSelect
from .common_form_element_select_option import CommonFormElementSelectOption
from .common_form_element_tag import CommonFormElementTag
from .common_form_element_text_area import CommonFormElementTextArea

# resolve all types which could not be imported at the module because of circular imports
_types = {name: value for name, value in list(globals().items()) if isinstance(value, type)}
for _type in _types.values():
    if _type is not BaseModel and issubclass(_type, BaseModel):
        _type.model_rebuild(_types_namespace=_types)
