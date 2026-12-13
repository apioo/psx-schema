use serde::{Serialize, Deserialize};
use crate::map::Map;
use crate::human_type::HumanType;
use crate::student::Student;

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct StudentMap {
    #[serde(rename = "totalResults", skip_serializing_if = "Option::is_none")]
    pub total_results: Option<i64>,

    #[serde(rename = "parent", skip_serializing_if = "Option::is_none")]
    pub parent: Option<HumanType>,

    #[serde(rename = "entries", skip_serializing_if = "Option::is_none")]
    pub entries: Option<Vec<Student>>,

}

