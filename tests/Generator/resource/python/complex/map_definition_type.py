from __future__ import annotations

from typing import Literal

from .collection_definition_type import CollectionDefinitionType


# Represents a map which contains a dynamic set of key value entries of the same type
class MapDefinitionType(CollectionDefinitionType):
    type: Literal["map"]
