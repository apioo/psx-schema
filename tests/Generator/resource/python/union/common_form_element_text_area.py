from __future__ import annotations

from typing import Literal

from .common_form_element import CommonFormElement


class CommonFormElementTextArea(CommonFormElement):
    type: Literal["http://fusio-project.org/ns/2015/form/textarea"]
    mode: str | None = None
