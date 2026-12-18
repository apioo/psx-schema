from __future__ import annotations

from pydantic import BaseModel, ConfigDict


# Base property type
class PropertyType(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    deprecated: bool | None = None
    description: str | None = None
    nullable: bool | None = None
    type: str
