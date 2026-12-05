use serde::{Serialize, Deserialize};
use crate::collection_definition_type::CollectionDefinitionType;
use crate::property_type::PropertyType;

// Represents a map which contains a dynamic set of key value entries of the same type
#[derive(Serialize, Deserialize)]
pub struct MapDefinitionType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "schema")]
    pub schema: Option<PropertyType>,

}

