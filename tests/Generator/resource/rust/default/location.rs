use serde::{Serialize, Deserialize};

// Location of the person
#[derive(Serialize, Deserialize)]
pub struct Location {
    #[serde(rename = "lat")]
    pub lat: Option<f64>,

    #[serde(rename = "long")]
    pub long: Option<f64>,

}

