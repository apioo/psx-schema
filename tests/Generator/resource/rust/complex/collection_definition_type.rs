use serde::{Serialize, Deserialize};
use crate::array_definition_type::ArrayDefinitionType;
use crate::map_definition_type::MapDefinitionType;
use crate::definition_type::DefinitionType;
use crate::property_type::PropertyType;

// Base collection type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct CollectionDefinitionType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    #[serde(rename = "schema", skip_serializing_if = "Option::is_none")]
    pub schema: Option<PropertyType>,

}

