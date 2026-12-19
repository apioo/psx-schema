use crate::collection_definition_type::CollectionDefinitionType;
use crate::property_type::PropertyType;
use serde::{Deserialize, Serialize};

/// Represents an array which contains a dynamic list of values of the same type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(tag = "type", rename = "array")]
pub struct ArrayDefinitionType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub schema: Option<PropertyType>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,
}

