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
#[derive(Debug, Clone, Serialize)]
#[serde(untagged)]
pub enum PropertyType {
    AnyPropertyType(AnyPropertyType),
    ArrayPropertyType(ArrayPropertyType),
    BooleanPropertyType(BooleanPropertyType),
    GenericPropertyType(GenericPropertyType),
    IntegerPropertyType(IntegerPropertyType),
    MapPropertyType(MapPropertyType),
    NumberPropertyType(NumberPropertyType),
    ReferencePropertyType(ReferencePropertyType),
    StringPropertyType(StringPropertyType),
}

impl Default for PropertyType {
    fn default() -> Self {
        PropertyType::AnyPropertyType(AnyPropertyType::default())
    }
}

impl<'de> Deserialize<'de> for PropertyType {
    fn deserialize<D: serde::Deserializer<'de>>(deserializer: D) -> Result<Self, D::Error> {
        let value = serde_json::Value::deserialize(deserializer)?;
        match value.get("type").and_then(serde_json::Value::as_str) {
            Some("any") => serde_json::from_value(value).map(PropertyType::AnyPropertyType),
            Some("array") => serde_json::from_value(value).map(PropertyType::ArrayPropertyType),
            Some("boolean") => serde_json::from_value(value).map(PropertyType::BooleanPropertyType),
            Some("generic") => serde_json::from_value(value).map(PropertyType::GenericPropertyType),
            Some("integer") => serde_json::from_value(value).map(PropertyType::IntegerPropertyType),
            Some("map") => serde_json::from_value(value).map(PropertyType::MapPropertyType),
            Some("number") => serde_json::from_value(value).map(PropertyType::NumberPropertyType),
            Some("reference") => serde_json::from_value(value).map(PropertyType::ReferencePropertyType),
            Some("string") => serde_json::from_value(value).map(PropertyType::StringPropertyType),
            _ => return Err(serde::de::Error::custom("unknown type of PropertyType")),
        }
        .map_err(serde::de::Error::custom)
    }
}

