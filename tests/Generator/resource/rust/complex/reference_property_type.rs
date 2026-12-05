use serde::{Serialize, Deserialize};
use crate::property_type::PropertyType;

// Represents a reference to a definition type
#[derive(Serialize, Deserialize)]
pub struct ReferencePropertyType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "target")]
    pub target: Option<String>,

    #[serde(rename = "template")]
    pub template: Option<std::collections::HashMap<String, String>>,

}

