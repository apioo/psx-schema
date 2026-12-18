from __future__ import annotations

from typing import Literal

from .property_type import PropertyType


# Represents an any value which allows any kind of value
class AnyPropertyType(PropertyType):
    type: Literal["any"]
