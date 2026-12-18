from __future__ import annotations

from typing import Literal

from .property_type import PropertyType


# Represents a generic value which can be replaced with a concrete type
class GenericPropertyType(PropertyType):
    type: Literal["generic"]
    name: str | None = None
