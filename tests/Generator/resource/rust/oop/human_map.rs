use serde::{Serialize, Deserialize};
use crate::map::Map;
use crate::human_type::HumanType;

#[derive(Serialize, Deserialize)]
pub struct HumanMap {
    #[serde(rename = "totalResults")]
    pub total_results: Option<i64>,

    #[serde(rename = "parent")]
    pub parent: Option<HumanType>,

    #[serde(rename = "entries")]
    pub entries: Option<Vec<HumanType>>,

}

