from __future__ import annotations

from .human_type import HumanType
from .map import Map
from .student import Student


class StudentMap(Map[HumanType, Student]):
    pass
