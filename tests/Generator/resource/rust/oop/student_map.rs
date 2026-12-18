use crate::human_type::HumanType;
use crate::map::Map;
use crate::student::Student;
use serde::{Deserialize, Serialize};

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct StudentMap {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub total_results: Option<i64>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub parent: Option<HumanType>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub entries: Option<Vec<Student>>,
}

