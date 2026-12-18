use crate::collection_property_type::CollectionPropertyType;
use crate::property_type::PropertyType;
use serde::{Deserialize, Serialize};

/// Represents an array which contains a dynamic list of values of the same type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct ArrayPropertyType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub schema: Option<PropertyType>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,
}

