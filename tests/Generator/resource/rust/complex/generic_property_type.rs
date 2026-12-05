use serde::{Serialize, Deserialize};
use crate::property_type::PropertyType;

// Represents a generic value which can be replaced with a concrete type
#[derive(Serialize, Deserialize)]
pub struct GenericPropertyType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

    #[serde(rename = "name")]
    pub name: Option<String>,

}

