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
#[derive(Serialize, Deserialize)]
pub struct PropertyType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

}

