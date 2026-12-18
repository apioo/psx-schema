from __future__ import annotations

from pydantic import BaseModel, ConfigDict

from .location import Location


# An simple author element with some description
class Author(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    title: str
    email: str | None = None
    categories: list[str] | None = None
    locations: list[Location] | None = None
    origin: Location | None = None
