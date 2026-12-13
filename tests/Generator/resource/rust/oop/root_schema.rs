use serde::{Serialize, Deserialize};
use crate::student_map::StudentMap;

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct RootSchema {
    #[serde(rename = "students", skip_serializing_if = "Option::is_none")]
    pub students: Option<StudentMap>,

}

