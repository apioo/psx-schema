use serde::{Serialize, Deserialize};
use crate::property_type::PropertyType;

// Represents an any value which allows any kind of value
#[derive(Serialize, Deserialize)]
pub struct AnyPropertyType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

}

