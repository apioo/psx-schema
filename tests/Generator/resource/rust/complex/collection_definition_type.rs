use crate::array_definition_type::ArrayDefinitionType;
use crate::map_definition_type::MapDefinitionType;
use serde::{Deserialize, Serialize};

/// Base collection type
#[derive(Debug, Clone, Serialize)]
#[serde(untagged)]
pub enum CollectionDefinitionType {
    ArrayDefinitionType(ArrayDefinitionType),
    MapDefinitionType(MapDefinitionType),
}

impl Default for CollectionDefinitionType {
    fn default() -> Self {
        CollectionDefinitionType::ArrayDefinitionType(ArrayDefinitionType::default())
    }
}

impl<'de> Deserialize<'de> for CollectionDefinitionType {
    fn deserialize<D: serde::Deserializer<'de>>(deserializer: D) -> Result<Self, D::Error> {
        let value = serde_json::Value::deserialize(deserializer)?;
        match value.get("type").and_then(serde_json::Value::as_str) {
            Some("array") => serde_json::from_value(value).map(CollectionDefinitionType::ArrayDefinitionType),
            Some("map") => serde_json::from_value(value).map(CollectionDefinitionType::MapDefinitionType),
            _ => return Err(serde::de::Error::custom("unknown type of CollectionDefinitionType")),
        }
        .map_err(serde::de::Error::custom)
    }
}

