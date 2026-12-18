from __future__ import annotations

from pydantic import BaseModel, ConfigDict


# Location of the person
class Location(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    lat: float | None = None
    long: float | None = None
