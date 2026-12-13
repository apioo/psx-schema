use serde::{Serialize, Deserialize};
use crate::any_property_type::AnyPropertyType;
use crate::array_property_type::ArrayPropertyType;
use crate::boolean_property_type::BooleanPropertyType;
use crate::generic_property_type::GenericPropertyType;
use crate::integer_property_type::IntegerPropertyType;
use crate::map_property_type::MapPropertyType;
use crate::number_property_type::NumberPropertyType;
use crate::reference_property_type::ReferencePropertyType;
use crate::string_property_type::StringPropertyType;

// Base property type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct PropertyType {
    #[serde(rename = "deprecated", skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description", skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(rename = "nullable", skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(rename = "type", skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

}

