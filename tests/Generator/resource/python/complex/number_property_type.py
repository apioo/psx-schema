from __future__ import annotations

from typing import Literal

from .scalar_property_type import ScalarPropertyType


# Represents a float value
class NumberPropertyType(ScalarPropertyType):
    type: Literal["number"]
