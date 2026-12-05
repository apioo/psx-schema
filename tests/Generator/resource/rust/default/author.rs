use serde::{Serialize, Deserialize};
use crate::location::Location;

// An simple author element with some description
#[derive(Serialize, Deserialize)]
pub struct Author {
    #[serde(rename = "title")]
    pub title: String,

    #[serde(rename = "email")]
    pub email: Option<String>,

    #[serde(rename = "categories")]
    pub categories: Option<Vec<String>>,

    #[serde(rename = "locations")]
    pub locations: Option<Vec<Location>>,

    #[serde(rename = "origin")]
    pub origin: Option<Location>,

}

