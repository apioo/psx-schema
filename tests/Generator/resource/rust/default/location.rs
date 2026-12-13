use serde::{Serialize, Deserialize};

// Location of the person
#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct Location {
    #[serde(rename = "lat", skip_serializing_if = "Option::is_none")]
    pub lat: Option<f64>,

    #[serde(rename = "long", skip_serializing_if = "Option::is_none")]
    pub long: Option<f64>,

}

