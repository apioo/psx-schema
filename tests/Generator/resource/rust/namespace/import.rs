mod FooBar;

use serde::{Serialize, Deserialize};
use crate::student_map::StudentMap;
use crate::student::Student;

#[derive(Serialize, Deserialize)]
pub struct Import {
    #[serde(rename = "students")]
    pub students: Option<My::Import::StudentMap>,

    #[serde(rename = "student")]
    pub student: Option<My::Import::Student>,

}

