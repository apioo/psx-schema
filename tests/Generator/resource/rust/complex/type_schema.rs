use serde::{Serialize, Deserialize};
use crate::definition_type::DefinitionType;

// TypeSchema specification
#[derive(Serialize, Deserialize)]
pub struct TypeSchema {
    #[serde(rename = "definitions")]
    pub definitions: Option<std::collections::HashMap<String, DefinitionType>>,

    #[serde(rename = "import")]
    pub import: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "root")]
    pub root: Option<String>,

}

