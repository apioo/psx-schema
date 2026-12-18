from __future__ import annotations

from pydantic import Field

from .human_type import HumanType


class Student(HumanType):
    matricle_number: str | None = Field(default=None, alias="matricleNumber")
