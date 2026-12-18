from __future__ import annotations

from typing import Generic, TypeVar

from pydantic import BaseModel, ConfigDict, Field

P = TypeVar("P")
T = TypeVar("T")


class Map(BaseModel, Generic[P, T]):
    model_config = ConfigDict(populate_by_name=True)
    total_results: int | None = Field(default=None, alias="totalResults")
    parent: P | None = None
    entries: list[T] | None = None
