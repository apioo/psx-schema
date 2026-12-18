from __future__ import annotations

from pydantic import BaseModel, ConfigDict


class CommonFormElement(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    type: str
    element: str | None = None
    name: str | None = None
    title: str | None = None
    help: str | None = None
