use crate::any_property_type::AnyPropertyType;
use crate::array_property_type::ArrayPropertyType;
use crate::boolean_property_type::BooleanPropertyType;
use crate::generic_property_type::GenericPropertyType;
use crate::integer_property_type::IntegerPropertyType;
use crate::map_property_type::MapPropertyType;
use crate::number_property_type::NumberPropertyType;
use crate::reference_property_type::ReferencePropertyType;
use crate::string_property_type::StringPropertyType;
use serde::{Deserialize, Serialize};

/// Base property type
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct PropertyType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub nullable: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,
}

