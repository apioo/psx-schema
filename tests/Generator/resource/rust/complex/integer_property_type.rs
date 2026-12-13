use serde::{Serialize, Deserialize};
use crate::scalar_property_type::ScalarPropertyType;

// Represents an integer value
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct IntegerPropertyType {
    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "nullable", skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

}

