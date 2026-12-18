use crate::definition_type::DefinitionType;
use serde::{Deserialize, Serialize};

/// TypeSchema specification
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct TypeSchema {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub definitions: Option<std::collections::HashMap<String, DefinitionType>>,

    /// Allows to import other TypeSchema documents. It contains a map where the key is the namespace and the value points to a remote document. The value is a URL and a code generator should support at least the following schemes: file, http, https
    #[serde(skip_serializing_if = "Option::is_none")]
    pub import: Option<std::collections::HashMap<String, String>>,

    /// Specifies the root type of your specification, this must be a key which is available at the definitions map
    #[serde(skip_serializing_if = "Option::is_none")]
    pub root: Option<String>,
}

