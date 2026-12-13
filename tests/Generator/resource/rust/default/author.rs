use serde::{Serialize, Deserialize};
use crate::location::Location;

// An simple author element with some description
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct Author {
    #[serde(rename = "title")]
    pub title: String,

    #[serde(rename = "email", skip_serializing_if = "Option::is_none")]
    pub email: Option<String>,

    #[serde(rename = "categories", skip_serializing_if = "Option::is_none")]
    pub categories: Option<Vec<String>>,

    #[serde(rename = "locations", skip_serializing_if = "Option::is_none")]
    pub locations: Option<Vec<Location>>,

    #[serde(rename = "origin", skip_serializing_if = "Option::is_none")]
    pub origin: Option<Location>,

}

