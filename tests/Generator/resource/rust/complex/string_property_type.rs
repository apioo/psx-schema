use serde::{Serialize, Deserialize};
use crate::scalar_property_type::ScalarPropertyType;

// Represents a string value
#[derive(Serialize, Deserialize)]
pub struct StringPropertyType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "default")]
    pub default: Option<String>,

    #[serde(rename = "format")]
    pub format: Option<String>,

}

