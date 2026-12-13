use serde::{Serialize, Deserialize};
use crate::collection_property_type::CollectionPropertyType;
use crate::property_type::PropertyType;

// Represents a map which contains a dynamic set of key value entries of the same type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct MapPropertyType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "nullable", skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    #[serde(rename = "schema", skip_serializing_if = "Option::is_none")]
    pub schema: Option<PropertyType>,

}

