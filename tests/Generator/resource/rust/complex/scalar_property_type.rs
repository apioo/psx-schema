use serde::{Serialize, Deserialize};
use crate::boolean_property_type::BooleanPropertyType;
use crate::integer_property_type::IntegerPropertyType;
use crate::number_property_type::NumberPropertyType;
use crate::string_property_type::StringPropertyType;
use crate::property_type::PropertyType;

// Base scalar property type
#[derive(Serialize, Deserialize)]
pub struct ScalarPropertyType {
    #[serde(rename = "deprecated")]
    pub deprecated: Option<bool>,

    #[serde(rename = "description")]
    pub description: Option<String>,

    #[serde(rename = "nullable")]
    pub nullable: Option<bool>,

    #[serde(rename = "type")]
    pub _type: Option<String>,

}

