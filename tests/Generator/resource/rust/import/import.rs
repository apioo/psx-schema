use serde::{Serialize, Deserialize};
use crate::student_map::StudentMap;
use crate::student::Student;

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct Import {
    #[serde(rename = "students", skip_serializing_if = "Option::is_none")]
    pub students: Option<StudentMap>,

    #[serde(rename = "student", skip_serializing_if = "Option::is_none")]
    pub student: Option<Student>,

}

