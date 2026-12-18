from __future__ import annotations

from typing import Literal

from .collection_property_type import CollectionPropertyType


# Represents an array which contains a dynamic list of values of the same type
class ArrayPropertyType(CollectionPropertyType):
    type: Literal["array"]
