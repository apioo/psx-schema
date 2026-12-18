use crate::property_type::PropertyType;
use serde::{Deserialize, Serialize};

/// Represents a reference to a definition type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct ReferencePropertyType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    /// The target type, this must be a key which is available at the definitions map
    #[serde(skip_serializing_if = "Option::is_none")]
    pub target: Option<String>,

    /// A map where the key is the name of the generic and the value must point to a key under the definitions keyword. This can be used in case the target points to a type which contains generics, then it is possible to replace those generics with a concrete type
    #[serde(skip_serializing_if = "Option::is_none")]
    pub template: Option<std::collections::HashMap<String, String>>,
}

