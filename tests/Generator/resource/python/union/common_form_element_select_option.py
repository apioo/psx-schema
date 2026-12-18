from __future__ import annotations

from pydantic import BaseModel, ConfigDict


class CommonFormElementSelectOption(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    key: str | None = None
    value: str | None = None
