from __future__ import annotations

from typing import Literal

from .common_form_element import CommonFormElement
from .common_form_element_select_option import CommonFormElementSelectOption


class CommonFormElementSelect(CommonFormElement):
    type: Literal["http://fusio-project.org/ns/2015/form/select"]
    options: list[CommonFormElementSelectOption] | None = None
