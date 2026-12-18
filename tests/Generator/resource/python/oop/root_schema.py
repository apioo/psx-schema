from __future__ import annotations

from pydantic import BaseModel, ConfigDict

from .student_map import StudentMap


class RootSchema(BaseModel):
    model_config = ConfigDict(populate_by_name=True)
    students: StudentMap | None = None
