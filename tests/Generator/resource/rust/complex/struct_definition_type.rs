use serde::{Serialize, Deserialize};
use crate::definition_type::DefinitionType;
use crate::reference_property_type::ReferencePropertyType;
use crate::property_type::PropertyType;

// A struct represents a class/structure with a fix set of defined properties
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct StructDefinitionType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    #[serde(rename = "base", skip_serializing_if = "Option::is_none")]
    pub base: Option<bool>,

    #[serde(rename = "discriminator", skip_serializing_if = "Option::is_none")]
    pub discriminator: Option<String>,

    #[serde(rename = "mapping", skip_serializing_if = "Option::is_none")]
    pub mapping: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "parent", skip_serializing_if = "Option::is_none")]
    pub parent: Option<ReferencePropertyType>,

    #[serde(rename = "properties", skip_serializing_if = "Option::is_none")]
    pub properties: Option<std::collections::HashMap<String, PropertyType>>,

}

