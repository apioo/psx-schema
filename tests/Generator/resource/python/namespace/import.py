from __future__ import annotations

from my.import import Student
from pydantic import BaseModel, ConfigDict


class Import(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    students: StudentMap | None = None
    student: Student | None = None
