from __future__ import annotations

import datetime
from typing import Any

from pydantic import BaseModel, ConfigDict, Field

from .author import Author
from .meta import Meta


# An general news entry
class News(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    config: Meta | None = None
    inline_config: dict[str, str] | None = Field(default=None, alias="inlineConfig")
    map_tags: dict[str, str] | None = Field(default=None, alias="mapTags")
    map_receiver: dict[str, Author] | None = Field(default=None, alias="mapReceiver")
    tags: list[str] | None = None
    receiver: list[Author] | None = None
    data: list[list[float]] | None = None
    read: bool | None = None
    author: Author
    meta: Meta | None = None
    send_date: datetime.date | None = Field(default=None, alias="sendDate")
    read_date: datetime.datetime | None = Field(default=None, alias="readDate")
    price: float | None = Field(default=None, deprecated=True)
    rating: int | None = None
    content: str
    question: str | None = None
    version: str | None = "1.0"
    coffee_time: datetime.time | None = Field(default=None, alias="coffeeTime")
    captcha: str | None = Field(default=None, alias="g-recaptcha-response")
    media_fields: str | None = Field(default=None, alias="media.fields")
    payload: Any | None = None
