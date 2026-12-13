use serde::{Serialize, Deserialize};
use crate::definition_type::DefinitionType;

// TypeSchema specification
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct TypeSchema {
    #[serde(rename = "definitions", skip_serializing_if = "Option::is_none")]
    pub definitions: Option<std::collections::HashMap<String, DefinitionType>>,

    #[serde(rename = "import", skip_serializing_if = "Option::is_none")]
    pub import: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "root", skip_serializing_if = "Option::is_none")]
    pub root: Option<String>,

}

