use crate::array_property_type::ArrayPropertyType;
use crate::map_property_type::MapPropertyType;
use serde::{Deserialize, Serialize};

/// Base collection property type
#[derive(Debug, Clone, Serialize)]
#[serde(untagged)]
pub enum CollectionPropertyType {
    ArrayPropertyType(ArrayPropertyType),
    MapPropertyType(MapPropertyType),
}

impl Default for CollectionPropertyType {
    fn default() -> Self {
        CollectionPropertyType::ArrayPropertyType(ArrayPropertyType::default())
    }
}

impl<'de> Deserialize<'de> for CollectionPropertyType {
    fn deserialize<D: serde::Deserializer<'de>>(deserializer: D) -> Result<Self, D::Error> {
        let value = serde_json::Value::deserialize(deserializer)?;
        match value.get("type").and_then(serde_json::Value::as_str) {
            Some("array") => serde_json::from_value(value).map(CollectionPropertyType::ArrayPropertyType),
            Some("map") => serde_json::from_value(value).map(CollectionPropertyType::MapPropertyType),
            _ => return Err(serde::de::Error::custom("unknown type of CollectionPropertyType")),
        }
        .map_err(serde::de::Error::custom)
    }
}

