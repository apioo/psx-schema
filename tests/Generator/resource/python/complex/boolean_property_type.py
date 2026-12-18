from __future__ import annotations

from typing import Literal

from .scalar_property_type import ScalarPropertyType


# Represents a boolean value
class BooleanPropertyType(ScalarPropertyType):
    type: Literal["boolean"]
