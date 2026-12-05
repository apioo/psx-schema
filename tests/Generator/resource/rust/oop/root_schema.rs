use serde::{Serialize, Deserialize};
use crate::student_map::StudentMap;

#[derive(Serialize, Deserialize)]
pub struct RootSchema {
    #[serde(rename = "students")]
    pub students: Option<StudentMap>,

}

