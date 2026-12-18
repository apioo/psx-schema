use crate::array_definition_type::ArrayDefinitionType;
use crate::definition_type::DefinitionType;
use crate::map_definition_type::MapDefinitionType;
use crate::property_type::PropertyType;
use serde::{Deserialize, Serialize};

/// Base collection type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct CollectionDefinitionType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub schema: Option<PropertyType>,
}

