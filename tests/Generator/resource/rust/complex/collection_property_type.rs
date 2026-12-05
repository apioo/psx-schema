use serde::{Serialize, Deserialize};
use crate::array_property_type::ArrayPropertyType;
use crate::map_property_type::MapPropertyType;
use crate::property_type::PropertyType;

// Base collection property type
#[derive(Serialize, Deserialize)]
pub struct CollectionPropertyType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "schema")]
    pub schema: Option<PropertyType>,

}

