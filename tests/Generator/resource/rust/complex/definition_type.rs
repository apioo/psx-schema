use crate::array_definition_type::ArrayDefinitionType;
use crate::map_definition_type::MapDefinitionType;
use crate::struct_definition_type::StructDefinitionType;
use serde::{Deserialize, Serialize};

/// Base definition type
#[derive(Debug, Clone, Serialize)]
#[serde(untagged)]
pub enum DefinitionType {
    ArrayDefinitionType(ArrayDefinitionType),
    MapDefinitionType(MapDefinitionType),
    StructDefinitionType(StructDefinitionType),
}

impl Default for DefinitionType {
    fn default() -> Self {
        DefinitionType::ArrayDefinitionType(ArrayDefinitionType::default())
    }
}

impl<'de> Deserialize<'de> for DefinitionType {
    fn deserialize<D: serde::Deserializer<'de>>(deserializer: D) -> Result<Self, D::Error> {
        let value = serde_json::Value::deserialize(deserializer)?;
        match value.get("type").and_then(serde_json::Value::as_str) {
            Some("array") => serde_json::from_value(value).map(DefinitionType::ArrayDefinitionType),
            Some("map") => serde_json::from_value(value).map(DefinitionType::MapDefinitionType),
            Some("struct") => serde_json::from_value(value).map(DefinitionType::StructDefinitionType),
            _ => return Err(serde::de::Error::custom("unknown type of DefinitionType")),
        }
        .map_err(serde::de::Error::custom)
    }
}

