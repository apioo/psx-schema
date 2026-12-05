use serde::{Serialize, Deserialize};
use crate::scalar_property_type::ScalarPropertyType;

// Represents a boolean value
#[derive(Serialize, Deserialize)]
pub struct BooleanPropertyType {
    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

}

