use crate::boolean_property_type::BooleanPropertyType;
use crate::integer_property_type::IntegerPropertyType;
use crate::number_property_type::NumberPropertyType;
use crate::string_property_type::StringPropertyType;
use serde::{Deserialize, Serialize};

/// Base scalar property type
#[derive(Debug, Clone, Serialize)]
#[serde(untagged)]
pub enum ScalarPropertyType {
    BooleanPropertyType(BooleanPropertyType),
    IntegerPropertyType(IntegerPropertyType),
    NumberPropertyType(NumberPropertyType),
    StringPropertyType(StringPropertyType),
}

impl Default for ScalarPropertyType {
    fn default() -> Self {
        ScalarPropertyType::BooleanPropertyType(BooleanPropertyType::default())
    }
}

impl<'de> Deserialize<'de> for ScalarPropertyType {
    fn deserialize<D: serde::Deserializer<'de>>(deserializer: D) -> Result<Self, D::Error> {
        let value = serde_json::Value::deserialize(deserializer)?;
        match value.get("type").and_then(serde_json::Value::as_str) {
            Some("boolean") => serde_json::from_value(value).map(ScalarPropertyType::BooleanPropertyType),
            Some("integer") => serde_json::from_value(value).map(ScalarPropertyType::IntegerPropertyType),
            Some("number") => serde_json::from_value(value).map(ScalarPropertyType::NumberPropertyType),
            Some("string") => serde_json::from_value(value).map(ScalarPropertyType::StringPropertyType),
            _ => return Err(serde::de::Error::custom("unknown type of ScalarPropertyType")),
        }
        .map_err(serde::de::Error::custom)
    }
}

