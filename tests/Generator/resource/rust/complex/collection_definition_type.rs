use serde::{Serialize, Deserialize};
use crate::array_definition_type::ArrayDefinitionType;
use crate::map_definition_type::MapDefinitionType;
use crate::definition_type::DefinitionType;
use crate::property_type::PropertyType;

// Base collection type
#[derive(Serialize, Deserialize)]
pub struct CollectionDefinitionType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "schema")]
    pub schema: Option<PropertyType>,

}

