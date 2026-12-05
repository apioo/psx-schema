use serde::{Serialize, Deserialize};
use crate::collection_property_type::CollectionPropertyType;
use crate::property_type::PropertyType;

// Represents an array which contains a dynamic list of values of the same type
#[derive(Serialize, Deserialize)]
pub struct ArrayPropertyType {
    #[serde(rename = "schema")]
    pub schema: Option<PropertyType>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

}

