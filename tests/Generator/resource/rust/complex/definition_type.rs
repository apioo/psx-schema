use crate::array_definition_type::ArrayDefinitionType;
use crate::map_definition_type::MapDefinitionType;
use crate::struct_definition_type::StructDefinitionType;
use serde::{Deserialize, Serialize};

/// Base definition type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct DefinitionType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,
}

