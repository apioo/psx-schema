from __future__ import annotations

from typing import Literal

from .property_type import PropertyType


# Represents a reference to a definition type
class ReferencePropertyType(PropertyType):
    type: Literal["reference"]
    target: str | None = None
    template: dict[str, str] | None = None
