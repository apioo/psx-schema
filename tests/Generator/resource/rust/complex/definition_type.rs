use serde::{Serialize, Deserialize};
use crate::array_definition_type::ArrayDefinitionType;
use crate::map_definition_type::MapDefinitionType;
use crate::struct_definition_type::StructDefinitionType;

// Base definition type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct DefinitionType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

}

