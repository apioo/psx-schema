use serde::{Serialize, Deserialize};
use crate::collection_property_type::CollectionPropertyType;
use crate::property_type::PropertyType;

// Represents a map which contains a dynamic set of key value entries of the same type
#[derive(Serialize, Deserialize)]
pub struct MapPropertyType {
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

