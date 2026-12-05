use serde::{Serialize, Deserialize};
use crate::definition_type::DefinitionType;
use crate::reference_property_type::ReferencePropertyType;
use crate::property_type::PropertyType;

// A struct represents a class/structure with a fix set of defined properties
#[derive(Serialize, Deserialize)]
pub struct StructDefinitionType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "base")]
    pub base: Option<bool>,

    #[serde(rename = "discriminator")]
    pub discriminator: Option<String>,

    #[serde(rename = "mapping")]
    pub mapping: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "parent")]
    pub parent: Option<ReferencePropertyType>,

    #[serde(rename = "properties")]
    pub properties: Option<std::collections::HashMap<String, PropertyType>>,

}

