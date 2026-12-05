use serde::{Serialize, Deserialize};
use crate::human_type::HumanType;

#[derive(Serialize, Deserialize)]
pub struct Student {
    #[serde(rename = "firstName")]
    pub first_name: Option<String>,

    #[serde(rename = "parent")]
    pub parent: Option<HumanType>,

    #[serde(rename = "matricleNumber")]
    pub matricle_number: Option<String>,

}

