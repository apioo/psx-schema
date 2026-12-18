from __future__ import annotations

from pydantic import BaseModel, ConfigDict, Field


class HumanType(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    first_name: str | None = Field(default=None, alias="firstName")
    parent: HumanType | None = None
