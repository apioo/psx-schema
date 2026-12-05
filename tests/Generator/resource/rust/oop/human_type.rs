use serde::{Serialize, Deserialize};

#[derive(Serialize, Deserialize)]
pub struct HumanType {
    #[serde(rename = "firstName")]
    pub first_name: Option<String>,

    #[serde(rename = "parent")]
    pub parent: Option<Box<HumanType>>,

}

