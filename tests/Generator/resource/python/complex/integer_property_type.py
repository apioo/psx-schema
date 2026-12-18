from __future__ import annotations

from typing import Literal

from .scalar_property_type import ScalarPropertyType


# Represents an integer value
class IntegerPropertyType(ScalarPropertyType):
    type: Literal["integer"]
