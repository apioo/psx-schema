use serde::{Serialize, Deserialize};
use crate::property_type::PropertyType;

// Represents a reference to a definition type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct ReferencePropertyType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "nullable", skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    #[serde(rename = "target", skip_serializing_if = "Option::is_none")]
    pub target: Option<String>,

    #[serde(rename = "template", skip_serializing_if = "Option::is_none")]
    pub template: Option<std::collections::HashMap<String, String>>,

}

