use serde::{Serialize, Deserialize};
use crate::boolean_property_type::BooleanPropertyType;
use crate::integer_property_type::IntegerPropertyType;
use crate::number_property_type::NumberPropertyType;
use crate::string_property_type::StringPropertyType;
use crate::property_type::PropertyType;

// Base scalar property type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct ScalarPropertyType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "nullable", skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

}

