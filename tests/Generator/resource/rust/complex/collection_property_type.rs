use serde::{Serialize, Deserialize};
use crate::array_property_type::ArrayPropertyType;
use crate::map_property_type::MapPropertyType;
use crate::property_type::PropertyType;

// Base collection property type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct CollectionPropertyType {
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

