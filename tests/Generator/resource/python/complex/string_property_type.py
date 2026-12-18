from __future__ import annotations

from typing import Literal

from .scalar_property_type import ScalarPropertyType


# Represents a string value
class StringPropertyType(ScalarPropertyType):
    type: Literal["string"]
    default: str | None = None
    format: str | None = None
