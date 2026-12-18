from __future__ import annotations

from collections import UserDict
from typing import Any

from pydantic import GetCoreSchemaHandler
from pydantic_core import CoreSchema, core_schema


class Meta(UserDict[str, str]):
    @classmethod
    def __get_pydantic_core_schema__(
        cls, source_type: Any, handler: GetCoreSchemaHandler
    ) -> CoreSchema:
        return core_schema.dict_schema(
            handler.generate_schema(str),
            handler.generate_schema(str),
        )
