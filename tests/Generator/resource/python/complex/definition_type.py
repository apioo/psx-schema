from __future__ import annotations

from pydantic import BaseModel, ConfigDict


# Base definition type
class DefinitionType(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    deprecated: bool | None = None
    description: str | None = None
    type: str
