use crate::location::Location;
use serde::{Deserialize, Serialize};

/// An simple author element with some description
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct Author {
    pub title: String,

    /// We will send no spam to this address
    #[serde(skip_serializing_if = "Option::is_none")]
    pub email: Option<String>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub categories: Option<Vec<String>>,

    /// Array of locations
    #[serde(skip_serializing_if = "Option::is_none")]
    pub locations: Option<Vec<Location>>,

    #[serde(skip_serializing_if = "Option::is_none")]
    pub origin: Option<Location>,
}

