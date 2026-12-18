use crate::boolean_property_type::BooleanPropertyType;
use crate::integer_property_type::IntegerPropertyType;
use crate::number_property_type::NumberPropertyType;
use crate::property_type::PropertyType;
use crate::string_property_type::StringPropertyType;
use serde::{Deserialize, Serialize};

/// Base scalar property type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct ScalarPropertyType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,
}

