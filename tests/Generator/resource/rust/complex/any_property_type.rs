use serde::{Serialize, Deserialize};
use crate::property_type::PropertyType;

// Represents an any value which allows any kind of value
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct AnyPropertyType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "nullable", skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

}

