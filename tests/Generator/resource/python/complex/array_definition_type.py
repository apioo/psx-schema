from __future__ import annotations

from typing import Literal

from .collection_definition_type import CollectionDefinitionType


# Represents an array which contains a dynamic list of values of the same type
class ArrayDefinitionType(CollectionDefinitionType):
    type: Literal["array"]
