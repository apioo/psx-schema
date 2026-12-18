use crate::scalar_property_type::ScalarPropertyType;
use serde::{Deserialize, Serialize};

/// Represents a string value
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct StringPropertyType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    /// Optional a default value for this property
    #[serde(skip_serializing_if = "Option::is_none")]
    pub default: Option<String>,

    /// Optional describes the format of the string. Supported are the following types: date, date-time and time. A code generator may use a fitting data type to represent such a format, if not supported it should fallback to a string
    #[serde(skip_serializing_if = "Option::is_none")]
    pub format: Option<String>,
}

