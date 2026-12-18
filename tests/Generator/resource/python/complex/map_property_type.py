from __future__ import annotations

from typing import Literal

from .collection_property_type import CollectionPropertyType


# Represents a map which contains a dynamic set of key value entries of the same type
class MapPropertyType(CollectionPropertyType):
    type: Literal["map"]
