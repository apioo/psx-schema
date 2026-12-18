use crate::student_map::StudentMap;
use serde::{Deserialize, Serialize};

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct RootSchema {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub students: Option<StudentMap>,
}

