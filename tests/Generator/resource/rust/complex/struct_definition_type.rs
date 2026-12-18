use crate::definition_type::DefinitionType;
use crate::property_type::PropertyType;
use crate::reference_property_type::ReferencePropertyType;
use serde::{Deserialize, Serialize};

/// A struct represents a class/structure with a fix set of defined properties
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
#[serde(rename_all = "camelCase")]
pub struct StructDefinitionType {
    #[serde(skip_serializing_if = "Option::is_none")]
    pub deprecated: Option<bool>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub description: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub _type: Option<String>,

    /// Indicates whether this is a base structure, default is false. If true the structure is used a base type, this means it is not possible to create an instance from this structure
    #[serde(skip_serializing_if = "Option::is_none")]
    pub base: Option<bool>,

    /// Optional the property name of a discriminator property. This should be only used in case this is also a base structure
    #[serde(skip_serializing_if = "Option::is_none")]
    pub discriminator: Option<String>,

    /// In case a discriminator is configured it is required to configure a mapping. The mapping is a map where the key is the type name (a key from the definitions map) and the value the actual discriminator type value
    #[serde(skip_serializing_if = "Option::is_none")]
    pub mapping: Option<std::collections::HashMap<String, String>>,

    /// Defines a parent type, all properties from the parent type are inherited
    #[serde(skip_serializing_if = "Option::is_none")]
    pub parent: Option<ReferencePropertyType>,

    /// Contains a map of available properties for this struct
    #[serde(skip_serializing_if = "Option::is_none")]
    pub properties: Option<std::collections::HashMap<String, PropertyType>>,
}

